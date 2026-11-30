<?php

namespace App\Models;

class ExamHistoryModel
{
    public function getHistoryByUser(int $userId): array
    {
        $stmt = db()->prepare("
            SELECT
                es.id as session_id,
                es.exam_id,
                es.status,
                es.started_at,
                es.submitted_at,
                es.score,
                e.title,
                e.duration,
                e.exam_pdf,
                e.start_time,
                e.end_time
            FROM exam_sessions es
            JOIN exams e ON es.exam_id = e.id
            WHERE es.user_id = ?
            ORDER BY es.started_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getExamInfo(int $examId): ?array
    {
        $stmt = db()->prepare("
            SELECT id, title, duration, exam_pdf, start_time, end_time
            FROM exams
            WHERE id = ?
        ");
        $stmt->execute([$examId]);

        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getQuestions(int $examId): array
    {
        $stmt = db()->prepare("
            SELECT
                q.id,
                q.type,
                q.question_text,
                q.question_image,
                q.pdf_file,
                q.audio_file,
                q.max_plays,
                q.question_number,
                q.option_a,
                q.option_b,
                q.option_c,
                q.option_d,
                q.option_e,
                q.points
            FROM questions q
            JOIN exam_questions eq ON q.id = eq.question_id
            WHERE eq.exam_id = ?
            ORDER BY eq.id ASC, q.created_at ASC
        ");
        $stmt->execute([$examId]);
        return $stmt->fetchAll();
    }

    public function getHistoryByUserAndExam(int $userId, int $examId): ?array
    {
        $stmt = db()->prepare("
            SELECT
                es.id as session_id,
                es.exam_id,
                es.status,
                es.started_at,
                es.submitted_at,
                e.title,
                e.duration,
                e.exam_pdf,
                e.start_time,
                e.end_time
            FROM exam_sessions es
            JOIN exams e ON es.exam_id = e.id
            WHERE es.user_id = ? AND es.exam_id = ?
            ORDER BY es.started_at DESC
            LIMIT 1
        ");
        $stmt->execute([$userId, $examId]);

        $row = $stmt->fetch();
        return $row ?: null;
    }
}
