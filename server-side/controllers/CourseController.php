<?php
// server-side/controllers/CourseController.php

require_once __DIR__ . '/../core/Response.php';

class CourseController
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function index()
    {
        // Fetch published courses with category name
        // Assuming categories table exists and joined by category_id
        $sql = "SELECT c.id, c.title, c.description, c.duration, c.level, c.image, cat.name as category 
                FROM courses c 
                LEFT JOIN categories cat ON c.category_id = cat.id 
                WHERE c.status = 'published' 
                ORDER BY c.created_at DESC";

        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            $courses = $stmt->fetchAll();
            Response::success($courses);
        } catch (PDOException $e) {
            Response::error('Failed to fetch courses: ' . $e->getMessage(), 500);
        }
    }

    public function show($id)
    {
        if (!$id) {
            Response::error('Course ID is required');
        }

        try {
            // 1. Fetch Course Details
            $sql = "SELECT c.*, cat.name as category 
                    FROM courses c 
                    LEFT JOIN categories cat ON c.category_id = cat.id 
                    WHERE c.id = :id AND c.status = 'published'";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['id' => $id]);
            $course = $stmt->fetch();

            if (!$course) {
                Response::error('Course not found', 404);
            }

            // 2. Fetch Lessons
            $sqlLessons = "SELECT id, title, duration, type 
                           FROM lessons 
                           WHERE course_id = :course_id 
                           ORDER BY order_num ASC";
            $stmtLessons = $this->pdo->prepare($sqlLessons);
            $stmtLessons->execute(['course_id' => $id]);
            $lessons = $stmtLessons->fetchAll();

            $course['lessons'] = $lessons;

            Response::success($course);
        } catch (PDOException $e) {
            Response::error('Failed to fetch course details: ' . $e->getMessage(), 500);
        }
    }
}
