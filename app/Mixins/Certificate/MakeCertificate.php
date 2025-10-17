<?php

namespace App\Mixins\Certificate;

use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use App\Models\UserMeta;
use App\Models\Certificate;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\CertificateTemplate;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class MakeCertificate
{
    public function makeQuizCertificate($quizResult)
    {
        $template = CertificateTemplate::where('status', 'publish')
            ->where('type', 'quiz')
            ->first();

        if (!empty($template)) {
            $quiz = $quizResult->quiz;
            $user = $quizResult->user;

            $userCertificate = $this->saveQuizCertificate($user, $quiz, $quizResult);

            $body = $this->makeBody(
                $template,
                $userCertificate,
                $user,
                $template->body,
                $quiz->webinar ? $quiz->webinar->title : '-',
                $quizResult->user_grade,
                $quiz->webinar->teacher->id,
                $quiz->webinar->teacher->full_name,
                $quiz->webinar->duration
            );

            $data = [
                'body' => $body
            ];

            $html = (string)view()->make('admin.certificates.create_template.show_certificate', $data);
            return $this->sendToApi($userCertificate, $html);
        }

        abort(404);
    }

    public function saveQuizCertificate($user, $quiz, $quizResult)
    {
        $certificate = Certificate::where('quiz_id', $quiz->id)
            ->where('student_id', $user->id)
            ->where('quiz_result_id', $quizResult->id)
            ->first();

        $data = [
            'quiz_id' => $quiz->id,
            'student_id' => $user->id,
            'quiz_result_id' => $quizResult->id,
            'user_grade' => $quizResult->user_grade,
            'type' => 'quiz',
        ];

        if (!empty($certificate)) {
            $certificate->update($data);
        } else {
            $data['created_at'] = time();
            $certificate = Certificate::create($data);

            $notifyOptions = [
                '[c.title]' => $quiz->webinar ? $quiz->webinar->title : '-',
            ];
            sendNotification('new_certificate', $notifyOptions, $user->id);
        }

        return $certificate;
    }


    private function makeQrCode($template)
    {
        $size = 128;
        $elements = $template->elements;

        if (!empty($elements) and !empty($elements['qr_code']) and !empty($elements['qr_code']['image_size'])) {
            $size = (int)$elements['qr_code']['image_size'];
        }

        $url = url("/certificate_validation");
        return QrCode::size($size)->generate($url);
    }

    private function makeImage($certificateTemplate, $body)
    {
        $img = Image::make(public_path($certificateTemplate->image));


        if ($certificateTemplate->rtl) {
            $Arabic = new \I18N_Arabic('Glyphs');
            $body = $Arabic->utf8Glyphs($body);
        }

        $img->text($body, $certificateTemplate->position_x, $certificateTemplate->position_y, function ($font) use ($certificateTemplate) {
            $font->file($certificateTemplate->rtl ? public_path('assets/default/fonts/vazir/Vazir-Medium.ttf') : public_path('assets/default/fonts/Montserrat-Medium.ttf'));
            $font->size($certificateTemplate->font_size);
            $font->color($certificateTemplate->text_color);
            $font->align($certificateTemplate->rtl ? 'right' : 'left');
        });

        return $img;
    }
    public function makeCourseCertificate($certificate)
    {
        $template = CertificateTemplate::where('status', 'publish')
            ->where('type', 'course')
            ->first();


        $course = $certificate->webinar;

        if (!empty($template) and !empty($course)) {
            $user = $certificate->student;

            $userCertificate = $this->saveCourseCertificate($user, $course);
            $locale = app()->getLocale();
            $body = (!empty($template->translate($locale)) and !empty($template->translate($locale)->body)) ? $template->translate($locale)->body : $template->body;

            $body = $this->makeBody(
                $template,
                $userCertificate,
                $user,
                $body,
                $course->title,
                null,
                $course->teacher->id,
                $course->teacher->full_name,
                $course->duration
            );

            $data = [
                'body' => $body
            ];
            $html = (string)view()->make('admin.certificates.create_template.show_certificate', $data);

            return $this->sendToApi($userCertificate, $html);
        }

        $toastData = [
            'title' => trans('public.request_failed'),
            'msg' => trans('update.no_certificate_template_is_defined_for_courses'),
            'status' => 'error'
        ];

        return redirect()->back()->with(['toast' => $toastData]);
    }

    public function makeBundleCertificate($certificate)
    {

        $template = CertificateTemplate::where('status', 'publish')
            ->where('type', 'bundle')
            ->first();

        $bundle = $certificate->bundle;

        if (!empty($template) and !empty($bundle)) {
            $user = $certificate->student;

            $userCertificate = $this->saveBundleCertificate($user, $bundle);
            $locale = app()->getLocale();
            $body = (!empty($template->translate($locale)) and !empty($template->translate($locale)->body)) ? $template->translate($locale)->body : $template->body;

            $body = $this->makeBody(
                $template,
                $userCertificate,
                $user,
                $body,
                $bundle->title,
                null,
                $bundle->teacher->id,
                $bundle->teacher->full_name,
                $bundle->duration
            );

            $data = [
                'body' => $body
            ];

            $html = (string)view()->make('admin.certificates.create_template.show_certificate', $data);




            return $this->sendToApi($userCertificate, $html);
        }

        $toastData = [
            'title' => trans('public.request_failed'),
            'msg' => trans('update.no_certificate_template_is_defined_for_bundles'),
            'status' => 'error'
        ];

        return redirect()->back()->with(['toast' => $toastData]);
    }

    private function sendToApi($certificate, $html)
    {
        // Parse the existing HTML to extract background image and elements
        $backgroundImageUrl = $this->extractBackgroundImage($html);
        $elements = $this->extractElements($html);

        \Log::info('Extracted background URL: ' . $backgroundImageUrl);

        if (empty($backgroundImageUrl)) {
            \Log::error('No background image URL found in HTML');
            return redirect()->back()->with(['toast' => [
                'title' => trans('public.request_failed'),
                'msg' => 'No background image URL found in certificate template',
                'status' => 'error'
            ]]);
        }

        // Increase memory limit
        ini_set('memory_limit', '1024M');

        // Download and optimize image using GD
        $optimizedImage = $this->downloadAndOptimizeImage($backgroundImageUrl);

        if (!$optimizedImage) {
            return redirect()->back()->with(['toast' => [
                'title' => trans('public.request_failed'),
                'msg' => 'Failed to load certificate background image from: ' . $backgroundImageUrl,
                'status' => 'error'
            ]]);
        }

        // Scale elements from preview size (930x600) to PDF size
        $scaledElements = $this->scaleElements($elements, 930, 600, 297, 210);

        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('isPhpEnabled', true);
        $options->set('isHtml5ParserEnabled', true);
        $options->set('dpi', 96);

        $dompdf = new Dompdf($options);
        $dompdf->getOptions()->set('fontDir', storage_path('fonts'));


        $fullHtml = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }

        body {
            margin: 0;
            padding: 0;
            width: 297mm;
            height: 210mm;
            position: relative;
            font-family: "ltr-font-name", "rtl-font-name", sans-serif;
        }

        /* Load dynamic LTR and RTL fonts if provided */
        ' . (!empty($certificateLtrFont) ? "
        @font-face {
            font-family: 'ltr-font-name';
            font-style: normal;
            font-weight: 400;
            font-display: swap;
            src: url('" . url($certificateLtrFont) . "') format('truetype');
        }
        " : "") . '

        ' . (!empty($certificateRtlFont) ? "
        @font-face {
            font-family: 'rtl-font-name';
            font-style: normal;
            font-weight: 400;
            font-display: swap;
            src: url('" . url($certificateRtlFont) . "') format('truetype');
        }
        " : "") . '

        .certificate-wrapper {
            width: 100%;
            height: 100%;
            position: relative;
        }

        .certificate-background {
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            left: 0;
            object-fit: contain;
            z-index: 0;
        }

        .certificate-content {
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 1;
        }

        .draggable-element {
            position: absolute;
            white-space: nowrap;
            display: inline-block;
        }

        .draggable-element[data-name="student_name"],
        .draggable-element[data-name="course_name"] {
            width: auto;
            min-width: 200mm;
            left: 50% !important;
            transform: translateX(-50%);
            text-align: center;
            font-family: "ltr-font-name", sans-serif;
        }

        .draggable-element[data-name="date"] {
            text-align: right;
            font-family: "ltr-font-name", sans-serif;
        }
    </style>
</head>
<body>
    <div class="certificate-wrapper">
        <img src="' . $optimizedImage . '" class="certificate-background">
        <div class="certificate-content">
            ' . $scaledElements . '
        </div>
    </div>
</body>
</html>';

// <html>
// <head>
//     <meta charset="UTF-8">
//     <style>
//         @page {
//             size: A4 landscape;
//             margin: 0;
//         }
//         body {
//             margin: 0;
//             padding: 0;
//             width: 297mm;
//             height: 210mm;
//             position: relative;
//             font-family: DejaVu Sans, sans-serif;
//         }
//         .certificate-wrapper {
//             width: 100%;
//             height: 100%;
//             position: relative;
//         }
//         .certificate-background {
//             width: 100%;
//             height: 100%;
//             position: absolute;
//             top: 0;
//             left: 0;
//             object-fit: contain;
//         }
//         .certificate-content {
//             width: 100%;
//             height: 100%;
//             position: absolute;
//             top: 0;
//             left: 0;
//             z-index: 1;
//         }
//         .draggable-element {
//             position: absolute;
//             white-space: nowrap;
//             display: inline-block;
//         }
//         .draggable-element[data-name="student_name"],
//         .draggable-element[data-name="course_name"] {
//             width: auto;
//             min-width: 200mm;
//             left: 50% !important;
//             transform: translateX(-50%);
//             text-align: center;
//         }
//         .draggable-element[data-name="date"] {
//             text-align: right;
//         }
//     </style>
// </head>
// <body>
//     <div class="certificate-wrapper">
//         <img src="' . $optimizedImage . '" class="certificate-background">
//         <div class="certificate-content">
//             ' . $scaledElements . '
//         </div>
//     </div>
// </body>
// </html>';

        \Log::info('Generated PDF HTML template');

        try {
            $dompdf->loadHtml($fullHtml);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            $pdfOutput = $dompdf->output();

            // Save to storage
            $storage = Storage::disk('public');
            $path = auth()->id() . '/certificates';
            if (!$storage->exists($path)) {
                $storage->makeDirectory($path);
            }
            $fileName = "certificate_{$certificate->id}.pdf";
            $pdfPath = $path . '/' . $fileName;
            $storage->put($pdfPath, $pdfOutput);

            \Log::info('PDF generated successfully: ' . $pdfPath);

            return response($pdfOutput, 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline; filename="' . $fileName . '"')
                ->header('Cache-Control', 'public, max-age=31536000');

        } catch (\Exception $e) {
            \Log::error('Dompdf error: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            return redirect()->back()->with(['toast' => [
                'title' => trans('public.request_failed'),
                'msg' => 'Error generating PDF: ' . $e->getMessage(),
                'status' => 'error'
            ]]);
        }
    }

    private function scaleElements($elementsHtml, $fromWidth, $fromHeight, $toWidthMm, $toHeightMm)
    {
        \Log::info("Scaling elements from {$fromWidth}x{$fromHeight}px to {$toWidthMm}x{$toHeightMm}mm");

        // Calculate scaling factors
        $scaleX = $toWidthMm / $fromWidth;
        $scaleY = $toHeightMm / $fromHeight;

        \Log::info("Scale factors: X={$scaleX}, Y={$scaleY}");

        // Use regex to find and scale all position and size values
        $scaledHtml = preg_replace_callback(
            '/<div\s+class="draggable-element[^"]*"([^>]*)>/i',
            function($matches) use ($scaleX, $scaleY) {
                $attributes = $matches[1];
                $dataName = '';

                // Extract data-name attribute
                if (preg_match('/data-name="([^"]*)"/', $attributes, $nameMatch)) {
                    $dataName = $nameMatch[1];
                }

                // Extract and scale the style attribute
                if (preg_match('/style="([^"]*)"/i', $attributes, $styleMatch)) {
                    $style = $styleMatch[1];

                    // For student_name and course_name, don't scale left position (CSS will center them)
                    if ($dataName === 'student_name' || $dataName === 'course_name') {
                        // Remove any left positioning as CSS will handle it
                        $style = preg_replace('/left:\s*[0-9.]+px;?/', '', $style);
                    } else {
                        // Scale left position for other elements
                        $style = preg_replace_callback(
                            '/left:\s*([0-9.]+)px/',
                            function($m) use ($scaleX) {
                                $scaled = floatval($m[1]) * $scaleX;
                                return 'left: ' . round($scaled, 2) . 'mm';
                            },
                            $style
                        );
                    }

                    // Scale top position
                    $style = preg_replace_callback(
                        '/top:\s*([0-9.]+)px/',
                        function($m) use ($scaleY) {
                            $scaled = floatval($m[1]) * $scaleY;
                            return 'top: ' . round($scaled, 2) . 'mm';
                        },
                        $style
                    );

                    // Scale width if present
                    $style = preg_replace_callback(
                        '/width:\s*([0-9.]+)px/',
                        function($m) use ($scaleX) {
                            $scaled = floatval($m[1]) * $scaleX;
                            return 'width: ' . round($scaled, 2) . 'mm';
                        },
                        $style
                    );

                    // Scale height if present
                    $style = preg_replace_callback(
                        '/height:\s*([0-9.]+)px/',
                        function($m) use ($scaleY) {
                            $scaled = floatval($m[1]) * $scaleY;
                            return 'height: ' . round($scaled, 2) . 'mm';
                        },
                        $style
                    );

                    // Scale font-size if present (with 0.8 reduction factor)
                    $style = preg_replace_callback(
                        '/font-size:\s*([0-9.]+)px/',
                        function($m) use ($scaleX, $scaleY) {
                            $avgScale = ($scaleX + $scaleY) / 2;
                            $scaled = floatval($m[1]) * $avgScale * 0.8; // Reduce font size by 20%
                            return 'font-size: ' . round($scaled, 2) . 'mm';
                        },
                        $style
                    );

                    // Remove any conflicting text-align, margin, display from inline styles
                    // CSS will handle these
                    $style = preg_replace('/text-align:\s*[^;]+;?/', '', $style);
                    $style = preg_replace('/margin:\s*[^;]+;?/', '', $style);
                    $style = preg_replace('/display:\s*[^;]+;?/', '', $style);
                    $style = preg_replace('/width:\s*[^;]+!important;?/', '', $style);

                    // Clean up any double semicolons or trailing semicolons
                    $style = preg_replace('/;+/', ';', $style);
                    $style = rtrim($style, ';');

                    // Replace the old style with the new scaled style
                    $attributes = str_replace($styleMatch[0], 'style="' . $style . '"', $attributes);
                }

                return '<div class="draggable-element"' . $attributes . '>';
            },
            $elementsHtml
        );

        \Log::info('Elements scaled successfully');
        return $scaledHtml;
    }

// {
//     // Parse the existing HTML to extract background image and elements
//     $backgroundImageUrl = $this->extractBackgroundImage($html);
//     $elements = $this->extractElements($html);

//     \Log::info('Extracted background URL: ' . $backgroundImageUrl);

//     if (empty($backgroundImageUrl)) {
//         \Log::error('No background image URL found in HTML');
//         return redirect()->back()->with(['toast' => [
//             'title' => trans('public.request_failed'),
//             'msg' => 'No background image URL found in certificate template',
//             'status' => 'error'
//         ]]);
//     }

//     // Increase memory limit
//     ini_set('memory_limit', '1024M');

//     // Download and optimize image using GD
//     $optimizedImage = $this->downloadAndOptimizeImage($backgroundImageUrl);

//     if (!$optimizedImage) {
//         return redirect()->back()->with(['toast' => [
//             'title' => trans('public.request_failed'),
//             'msg' => 'Failed to load certificate background image from: ' . $backgroundImageUrl,
//             'status' => 'error'
//         ]]);
//     }

//     // Scale elements from preview size (930x600) to PDF size
//     $scaledElements = $this->scaleElements($elements, 930, 600, 297, 210);

//     $options = new Options();
//     $options->set('isRemoteEnabled', false);
//     $options->set('isPhpEnabled', true);
//     $options->set('isHtml5ParserEnabled', true);
//     $options->set('dpi', 96);

//     $dompdf = new Dompdf($options);
//     $dompdf->getOptions()->set('fontDir', storage_path('fonts'));

//     $fullHtml = '<!DOCTYPE html>
// <html>
// <head>
//     <meta charset="UTF-8">
//     <style>
//         @page {
//             size: A4 landscape;
//             margin: 0;
//         }
//         body {
//             margin: 0;
//             padding: 0;
//             width: 297mm;
//             height: 210mm;
//             position: relative;
//             font-family: DejaVu Sans, sans-serif;
//             font-size: 14px !important;
//         }
//         .certificate-wrapper {
//             width: 100%;
//             height: 100%;
//             position: relative;
//         }
//         .certificate-background {
//             width: 100%;
//             height: 100%;
//             position: absolute;
//             top: 0;
//             left: 0;
//             object-fit: contain;
//         }
//         .certificate-content {
//             width: 100%;
//             height: 100%;
//             position: absolute;
//             top: 0;
//             left: 0;
//             z-index: 1;
//         }
//         .draggable-element {
//             position: absolute;
//             white-space: pre-wrap;
//         }
//     </style>
// </head>
// <body>
//     <div class="certificate-wrapper">
//         <img src="' . $optimizedImage . '" class="certificate-background">
//         <div class="certificate-content">
//             ' . $scaledElements . '
//         </div>
//     </div>
// </body>
// </html>';

//     \Log::info('Generated PDF HTML template');

//     try {
//         $dompdf->loadHtml($fullHtml);
//         $dompdf->setPaper('A4', 'landscape');
//         $dompdf->render();

//         $pdfOutput = $dompdf->output();

//         // Save to storage
//         $storage = Storage::disk('public');
//         $path = auth()->id() . '/certificates';
//         if (!$storage->exists($path)) {
//             $storage->makeDirectory($path);
//         }
//         $fileName = "certificate_{$certificate->id}.pdf";
//         $pdfPath = $path . '/' . $fileName;
//         $storage->put($pdfPath, $pdfOutput);

//         \Log::info('PDF generated successfully: ' . $pdfPath);

//         return response($pdfOutput, 200)
//             ->header('Content-Type', 'application/pdf')
//             ->header('Content-Disposition', 'inline; filename="' . $fileName . '"')
//             ->header('Cache-Control', 'public, max-age=31536000');

//     } catch (\Exception $e) {
//         \Log::error('Dompdf error: ' . $e->getMessage());
//         \Log::error($e->getTraceAsString());
//         return redirect()->back()->with(['toast' => [
//             'title' => trans('public.request_failed'),
//             'msg' => 'Error generating PDF: ' . $e->getMessage(),
//             'status' => 'error'
//         ]]);
//     }
// }

// private function scaleElements($elementsHtml, $fromWidth, $fromHeight, $toWidthMm, $toHeightMm)
// {
//     \Log::info("Scaling elements from {$fromWidth}x{$fromHeight}px to {$toWidthMm}x{$toHeightMm}mm");

//     // Calculate scaling factors
//     $scaleX = $toWidthMm / $fromWidth;
//     $scaleY = $toHeightMm / $fromHeight;

//     \Log::info("Scale factors: X={$scaleX}, Y={$scaleY}");

//     // Use regex to find and scale all position and size values
//     $scaledHtml = preg_replace_callback(
//         '/<div\s+class="draggable-element[^"]*"([^>]*)>/i',
//         function($matches) use ($scaleX, $scaleY) {
//             $attributes = $matches[1];

//             // Extract and scale the style attribute
//             if (preg_match('/style="([^"]*)"/i', $attributes, $styleMatch)) {
//                 $style = $styleMatch[1];

//                 // Scale left position
//                 $style = preg_replace_callback(
//                     '/left:\s*([0-9.]+)px/',
//                     function($m) use ($scaleX) {
//                         $scaled = floatval($m[1]) * $scaleX;
//                         return 'left: ' . round($scaled, 2) . 'mm';
//                     },
//                     $style
//                 );

//                 // Scale top position
//                 $style = preg_replace_callback(
//                     '/top:\s*([0-9.]+)px/',
//                     function($m) use ($scaleY) {
//                         $scaled = floatval($m[1]) * $scaleY;
//                         return 'top: ' . round($scaled, 2) . 'mm';
//                     },
//                     $style
//                 );

//                 // Scale width if present
//                 $style = preg_replace_callback(
//                     '/width:\s*([0-9.]+)px/',
//                     function($m) use ($scaleX) {
//                         $scaled = floatval($m[1]) * $scaleX;
//                         return 'width: ' . round($scaled, 2) . 'mm';
//                     },
//                     $style
//                 );

//                 // Scale height if present
//                 $style = preg_replace_callback(
//                     '/height:\s*([0-9.]+)px/',
//                     function($m) use ($scaleY) {
//                         $scaled = floatval($m[1]) * $scaleY;
//                         return 'height: ' . round($scaled, 2) . 'mm';
//                     },
//                     $style
//                 );

//                 // Scale font-size if present
//                 $style = preg_replace_callback(
//                     '/font-size:\s*([0-9.]+)px/',
//                     function($m) use ($scaleX, $scaleY) {
//                         $avgScale = ($scaleX + $scaleY) / 2;
//                         $scaled = floatval($m[1]) * $avgScale;
//                         return 'font-size: ' . round($scaled, 2) . 'mm';
//                     },
//                     $style
//                 );

//                 // Replace the old style with the new scaled style
//                 $attributes = str_replace($styleMatch[0], 'style="' . $style . '"', $attributes);
//             }

//             return '<div class="draggable-element"' . $attributes . '>';
//         },
//         $elementsHtml
//     );

//     \Log::info('Elements scaled successfully');
//     return $scaledHtml;
// }

    private function extractBackgroundImage($html)
    {
        \Log::info('Starting background image extraction');

        // Method 1: Direct regex for the specific pattern in your HTML
        if (preg_match('/background-image:\s*url\(&quot;(.*?)&quot;\)/', $html, $matches)) {
            $url = html_entity_decode($matches[1]);
            \Log::info('Extracted URL (method 1 - &quot;): ' . $url);
            return $url;
        }

        // Method 2: Look for the entire certificate-template-container div and extract style
        if (preg_match('/<div[^>]*class="certificate-template-container"[^>]*style="([^"]*background-image[^"]*)"[^>]*>/', $html, $matches)) {
            $style = $matches[1];
            \Log::info('Found container style: ' . $style);

            if (preg_match('/background-image:\s*url\([\'"]?(.*?)[\'"]?\)/', $style, $urlMatches)) {
                $url = html_entity_decode($urlMatches[1]);
                \Log::info('Extracted URL (method 2): ' . $url);
                return $url;
            }
        }

        // Method 3: Simple string extraction - find the URL after background-image
        $backgroundPos = strpos($html, 'background-image: url(');
        if ($backgroundPos !== false) {
            $urlStart = $backgroundPos + 20; // Length of "background-image: url("
            $urlEnd = strpos($html, ')', $urlStart);
            if ($urlEnd !== false) {
                $url = substr($html, $urlStart, $urlEnd - $urlStart);
                $url = trim($url, '"\'&quot;'); // Remove any quotes
                $url = html_entity_decode($url);
                \Log::info('Extracted URL (method 3): ' . $url);
                return $url;
            }
        }

        // Method 4: Debug - log the HTML to see what we're working with
        $htmlSnippet = substr($html, strpos($html, 'certificate-template-container'), 300);
        \Log::info('HTML snippet around certificate container: ' . $htmlSnippet);

        \Log::error('All background image extraction methods failed');
        return '';
    }

    private function downloadAndOptimizeImage($imageUrl)
    {
        try {
            \Log::info('Starting image download from: ' . $imageUrl);

            // Clean up the URL
            $cleanUrl = trim($imageUrl);
            $cleanUrl = html_entity_decode($cleanUrl);
            $cleanUrl = str_replace(' ', '%20', $cleanUrl); // Encode spaces

            \Log::info('Cleaned URL: ' . $cleanUrl);

            // Verify URL is valid
            if (!filter_var($cleanUrl, FILTER_VALIDATE_URL)) {
                \Log::error('Invalid URL: ' . $cleanUrl);
                return null;
            }

            // Use file_get_contents with context for simpler approach
            $context = stream_context_create([
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ],
                'http' => [
                    'timeout' => 30,
                    'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36\r\n"
                ]
            ]);

            $imageContent = @file_get_contents($cleanUrl, false, $context);

            if ($imageContent === false) {
                \Log::error('file_get_contents failed for URL: ' . $cleanUrl);

                // Fallback to cURL
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $cleanUrl);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
                curl_setopt($ch, CURLOPT_TIMEOUT, 30);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');

                $imageContent = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);

                if ($imageContent === false || $httpCode !== 200) {
                    \Log::error('cURL also failed. HTTP Code: ' . $httpCode);
                    return null;
                }
            }

            \Log::info('Image downloaded successfully. Size: ' . strlen($imageContent) . ' bytes');

            // Check if we have image content
            if (empty($imageContent)) {
                \Log::error('Downloaded image content is empty');
                return null;
            }

            // Use GD library to process image
            $img = @imagecreatefromstring($imageContent);
            if ($img === false) {
                \Log::error('GD failed to create image from string');

                // Try to determine what we actually downloaded
                $finfo = new \finfo(FILEINFO_MIME_TYPE);
                $mimeType = $finfo->buffer($imageContent);
                \Log::error('Downloaded content MIME type: ' . $mimeType);
                \Log::error('First 100 chars of content: ' . substr($imageContent, 0, 100));

                return null;
            }

            $width = imagesx($img);
            $height = imagesy($img);

            \Log::info("Original image dimensions: {$width}x{$height}");

            // Target dimensions for A4 landscape
            $targetWidth = $width;
            $targetHeight = $height;

            // Create new image
            $resized = imagecreatetruecolor($targetWidth, $targetHeight);

            // Fill with white background
            $white = imagecolorallocate($resized, 255, 255, 255);
            imagefill($resized, 0, 0, $white);

            // Calculate resize dimensions maintaining aspect ratio
            $ratio = min($targetWidth / $width, $targetHeight / $height);
            $newWidth = (int)($width * $ratio);
            $newHeight = (int)($height * $ratio);

            $x = (int)(($targetWidth - $newWidth) / 2);
            $y = (int)(($targetHeight - $newHeight) / 2);

            // Resize image
            imagecopyresampled($resized, $img, $x, $y, 0, 0, $newWidth, $newHeight, $width, $height);
            imagedestroy($img);

            \Log::info("Resized image to: {$targetWidth}x{$targetHeight}, placed at {$x},{$y}");

            // Convert to base64
            ob_start();
            imagepng($resized, null, 8);
            $optimizedContent = ob_get_clean();
            imagedestroy($resized);

            $base64 = base64_encode($optimizedContent);
            \Log::info('Image converted to base64. Length: ' . strlen($base64));

            return 'data:image/png;base64,' . $base64;

        } catch (\Exception $e) {
            \Log::error('Image optimization error: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            return null;
        }
    }

    private function extractElements($html)
    {
        \Log::info('Extracting draggable elements');

        // Simple extraction of all divs with draggable-element class
        preg_match_all('/<div\s+class="draggable-element[^"]*"[^>]*>.*?<\/div>/is', $html, $matches);

        $elements = $matches[0] ?? [];
        \Log::info('Found ' . count($elements) . ' draggable elements');

        foreach ($elements as $index => $element) {
            \Log::info("Element {$index}: " . substr(strip_tags($element), 0, 100));
        }

        return implode("\n", $elements);
    }
    private function makeBody($template, $userCertificate, $user, $body, $courseTitle = null, $userGrade = null, $teacherId = null, $teacherFullName = null, $duration = null)
    {
        $platformName = getGeneralSettings("site_name");

        $user_name = $user->full_name . ' ' . $user->middle_name . ' ' . $user->last_name;

        $body = str_replace('[student]', $user_name, $body);
        $body = str_replace('[student_name]', $user_name, $body);
        $body = str_replace('[platform_name]', $platformName, $body);
        $body = str_replace('[course]', $courseTitle, $body);
        $body = str_replace('[course_name]', $courseTitle, $body);
        $body = str_replace('[grade]', $userGrade, $body);
        $body = str_replace('[certificate_id]', $userCertificate->id, $body);
        $body = str_replace('[date]', Carbon::createFromTimestamp($userCertificate->created_at)->format('d/m/Y'), $body);
        $body = str_replace('[instructor_name]', $teacherFullName, $body);
        $body = str_replace('[duration]', $duration, $body);

        $qrCode = $this->makeQrCode($template);

        if (!empty($qrCode)) {
            $body = str_replace('[qr_code]', $qrCode, $body);
        }

        $instructorSignatureImg = null;
        if (!empty($teacherId)) {
            $instructorSignature = UserMeta::query()->where('user_id', $teacherId)
                ->where('name', 'signature')
                ->first();
            $instructorSignatureImg = (!empty($instructorSignature) and !empty($instructorSignature->value)) ? url($instructorSignature->value) : null;

            if (!empty($instructorSignatureImg)) {
                $instructorSignatureImg = "<img src='{$instructorSignatureImg}' style='max-width: 100%; max-height: 100%'/>";
            }
        }

        $body = str_replace('[instructor_signature]', $instructorSignatureImg, $body);

        $userCertificateAdditional = $user->userMetas->where('name', 'certificate_additional')->first();
        $userCertificateAdditionalValue = !empty($userCertificateAdditional) ? $userCertificateAdditional->value : null;
        $body = str_replace('[user_certificate_additional]', $userCertificateAdditionalValue, $body);

        return $body;
    }

    public function saveCourseCertificate($user, $course)
    {
        $certificate = Certificate::where('webinar_id', $course->id)
            ->where('student_id', $user->id)
            ->first();

        $data = [
            'webinar_id' => $course->id,
            'student_id' => $user->id,
            'type'       => 'course',
        ];

        if (!empty($certificate)) {
            $certificate->update($data);
        } else {
            $data['created_at'] = time();
            $certificate = Certificate::create($data);

            $notifyOptions = [
                '[c.title]' => $course->title,
            ];
            sendNotification('new_certificate', $notifyOptions, $user->id);
        }

        return $certificate;
    }

    public function saveBundleCertificate($user, $bundle)
    {
        $certificate = Certificate::where('bundle_id', $bundle->id)
            ->where('student_id', $user->id)
            ->first();

        $data = [
            'bundle_id' => $bundle->id,
            'student_id' => $user->id,
            'type' => 'bundle',
        ];

        if (!empty($certificate)) {
            $certificate->update($data);
        } else {
            $data['created_at'] = time();

            $certificate = Certificate::create($data);

            $notifyOptions = [
                '[c.title]' => $bundle->title,
            ];
            sendNotification('new_certificate', $notifyOptions, $user->id);
        }

        return $certificate;
    }
}

