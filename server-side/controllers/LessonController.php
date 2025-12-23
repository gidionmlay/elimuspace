<?php
// server-side/controllers/LessonController.php

require_once __DIR__ . '/../core/Response.php';

class LessonController
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function complete($userId, $lessonId)
    {
        if (!$lessonId) {
            Response::error('Lesson ID is required');
        }

        try {
            $this->pdo->beginTransaction();

            // 1. Mark Lesson as Complete
            // Using INSERT ... ON DUPLICATE KEY UPDATE to handle re-completions gracefully
            $sql = "INSERT INTO lesson_progress (user_id, lesson_id, completed, completed_at) 
                    VALUES (:user_id, :lesson_id, 1, NOW())
                    ON DUPLICATE KEY UPDATE completed = 1, completed_at = NOW()";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['user_id' => $userId, 'lesson_id' => $lessonId]);

            // 2. Check Course Completion
            // Get course_id for this lesson
            $courseSql = "SELECT course_id FROM lessons WHERE id = :lesson_id";
            $courseStmt = $this->pdo->prepare($courseSql);
            $courseStmt->execute(['lesson_id' => $lessonId]);
            $course = $courseStmt->fetch();

            if ($course) {
                $courseId = $course['course_id'];

                // Count total lessons
                $countSql = "SELECT COUNT(*) FROM lessons WHERE course_id = :course_id";
                $countStmt = $this->pdo->prepare($countSql);
                $countStmt->execute(['course_id' => $courseId]);
                $totalLessons = $countStmt->fetchColumn();

                // Count completed lessons
                $completedSql = "SELECT COUNT(*) FROM lesson_progress lp 
                                 JOIN lessons l ON lp.lesson_id = l.id 
                                 WHERE lp.user_id = :user_id AND l.course_id = :course_id AND lp.completed = 1";
                $completedStmt = $this->pdo->prepare($completedSql);
                $completedStmt->execute(['user_id' => $userId, 'course_id' => $courseId]);
                $completedLessons = $completedStmt->fetchColumn();

                if ($completedLessons >= $totalLessons) {
                    // Mark Course as Complete
                    $completeCourseSql = "INSERT INTO course_completions (user_id, course_id, completed_at) 
                                          VALUES (:user_id, :course_id, NOW())
                                          ON DUPLICATE KEY UPDATE completed_at = NOW()";
                    $completeCourseStmt = $this->pdo->prepare($completeCourseSql);
                    $completeCourseStmt->execute(['user_id' => $userId, 'course_id' => $courseId]);
                }
            }

            $this->pdo->commit();
            Response::success([], 'Lesson marked as complete');
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            Response::error('Failed to update progress: ' . $e->getMessage(), 500);
        }
    }
}
