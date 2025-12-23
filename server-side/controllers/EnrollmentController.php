<?php
// server-side/controllers/EnrollmentController.php

require_once __DIR__ . '/../core/Response.php';

class EnrollmentController
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function enroll($userId, $courseId)
    {
        if (!$courseId) {
            Response::error('Course ID is required');
        }

        try {
            // Check if already enrolled
            $checkSql = "SELECT id FROM enrollments WHERE user_id = :user_id AND course_id = :course_id";
            $stmt = $this->pdo->prepare($checkSql);
            $stmt->execute(['user_id' => $userId, 'course_id' => $courseId]);

            if ($stmt->fetch()) {
                Response::error('User already enrolled in this course', 409);
            }

            // Insert Enrollment
            $sql = "INSERT INTO enrollments (user_id, course_id, enrolled_at) VALUES (:user_id, :course_id, NOW())";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['user_id' => $userId, 'course_id' => $courseId]);

            Response::success([], 'Enrolled successfully');
        } catch (PDOException $e) {
            Response::error('Enrollment failed: ' . $e->getMessage(), 500);
        }
    }

    public function myCourses($userId)
    {
        try {
            // Fetch enrolled courses with progress summary
            // Assuming progress logic: count completed lessons
            $sql = "SELECT c.id, c.title, c.image, e.enrolled_at,
                           (SELECT COUNT(*) FROM lesson_progress lp 
                            JOIN lessons l ON lp.lesson_id = l.id 
                            WHERE lp.user_id = :user_id AND l.course_id = c.id AND lp.completed = 1) as completed_lessons,
                           (SELECT COUNT(*) FROM lessons l WHERE l.course_id = c.id) as total_lessons
                    FROM courses c
                    JOIN enrollments e ON c.id = e.course_id
                    WHERE e.user_id = :user_id
                    ORDER BY e.enrolled_at DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['user_id' => $userId]);
            $courses = $stmt->fetchAll();

            Response::success($courses);
        } catch (PDOException $e) {
            Response::error('Failed to fetch enrolled courses: ' . $e->getMessage(), 500);
        }
    }
}
