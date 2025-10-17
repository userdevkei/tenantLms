<?php
//                    // Expected learning items
//                    DB::raw("
//            CONCAT_WS(',',
//                GROUP_CONCAT(DISTINCT f.id),
//                GROUP_CONCAT(DISTINCT tl.id),
//                GROUP_CONCAT(DISTINCT se.id),
//                GROUP_CONCAT(DISTINCT wa.id),
//                GROUP_CONCAT(DISTINCT q.id)
//            ) AS learning_items
//        "),
//                    DB::raw("
//            (
//                COALESCE(COUNT(DISTINCT f.id), 0) +
//                COALESCE(COUNT(DISTINCT tl.id), 0) +
//                COALESCE(COUNT(DISTINCT se.id), 0) +
//                COALESCE(COUNT(DISTINCT wa.id), 0) +
//                COALESCE(COUNT(DISTINCT q.id), 0)
//            ) AS learning_items_count
//        "),
//
//                    // Student progress (already learned items)
//                    DB::raw("
//            CONCAT_WS(',',
//                GROUP_CONCAT(DISTINCT cl_files.file_id),
//                GROUP_CONCAT(DISTINCT cl_sessions.session_id),
//                GROUP_CONCAT(DISTINCT cl_text_lessons.text_lesson_id),
//                GROUP_CONCAT(DISTINCT wah.assignment_id),
//                GROUP_CONCAT(DISTINCT qr.quiz_id)
//            ) AS learned_items
//        "),
//                    DB::raw("
//            (
//                COALESCE(COUNT(DISTINCT cl_files.file_id), 0) +
//                COALESCE(COUNT(DISTINCT cl_sessions.session_id), 0) +
//                COALESCE(COUNT(DISTINCT cl_text_lessons.text_lesson_id), 0) +
//                COALESCE(COUNT(DISTINCT wah.assignment_id), 0) +
//                COALESCE(COUNT(DISTINCT qr.quiz_id), 0)
//            ) AS learned_items_count
//        "),

// Individual progress counts for each content type
//                    DB::raw("COUNT(DISTINCT cl_files.file_id) AS completed_files_count"),
//                    DB::raw("COUNT(DISTINCT cl_sessions.session_id) AS completed_sessions_count"),
//                    DB::raw("COUNT(DISTINCT cl_text_lessons.text_lesson_id) AS completed_text_lessons_count"),
//                    DB::raw("COUNT(DISTINCT wah.assignment_id) AS completed_assignments_count"),
//                    DB::raw("COUNT(DISTINCT qr.quiz_id) AS completed_quizzes_count"),
