<?php
require_once 'database/config.php';

// First, check if we have any courses
$result = $conn->query("SELECT id FROM cms2024_courses LIMIT 1");
if ($result->num_rows == 0) {
    // Add a sample course if none exists
    $sql = "INSERT INTO `cms2024_courses` (`course_code`, `course_name`, `description`, `credits`, `department`) VALUES
    ('CS101', 'Software Engineering', 'Learn programming, algorithms, and more.', 4, 'Computer Science')";
    
    if ($conn->query($sql)) {
        echo "Sample course added successfully<br>";
    } else {
        echo "Error adding sample course: " . $conn->error . "<br>";
        exit;
    }
}

// Get the first course ID
$result = $conn->query("SELECT id FROM cms2024_courses LIMIT 1");
$course = $result->fetch_assoc();
$course_id = $course['id'];

// Create class sections table
$sql = "CREATE TABLE IF NOT EXISTS `cms2024_class_sections` (
    `id` int(30) NOT NULL AUTO_INCREMENT,
    `course_id` int(30) NOT NULL,
    `section_title` varchar(100) NOT NULL,
    `section_description` text DEFAULT NULL,
    `section_order` int(11) DEFAULT 0,
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
    PRIMARY KEY (`id`),
    KEY `course_id` (`course_id`),
    FOREIGN KEY (`course_id`) REFERENCES `cms2024_courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

if ($conn->query($sql)) {
    echo "Class sections table created successfully<br>";
} else {
    echo "Error creating class sections table: " . $conn->error . "<br>";
}

// Create section materials table
$sql = "CREATE TABLE IF NOT EXISTS `cms2024_section_materials` (
    `id` int(30) NOT NULL AUTO_INCREMENT,
    `section_id` int(30) NOT NULL,
    `title` varchar(255) NOT NULL,
    `type` enum('video','document','pdf') NOT NULL,
    `url` varchar(255) DEFAULT NULL,
    `file_path` varchar(255) DEFAULT NULL,
    `file_name` varchar(255) DEFAULT NULL,
    `file_type` varchar(100) DEFAULT NULL,
    `file_size` int(11) DEFAULT NULL,
    `description` text DEFAULT NULL,
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
    PRIMARY KEY (`id`),
    KEY `section_id` (`section_id`),
    FOREIGN KEY (`section_id`) REFERENCES `cms2024_class_sections` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

if ($conn->query($sql)) {
    echo "Section materials table created successfully<br>";
} else {
    echo "Error creating section materials table: " . $conn->error . "<br>";
}

// Add sample class sections
$sql = "INSERT INTO `cms2024_class_sections` (`course_id`, `section_title`, `section_description`, `section_order`) VALUES
($course_id, 'Introduction to Software Engineering', 'Basic concepts and principles', 1),
($course_id, 'Software Development Life Cycle', 'Understanding SDLC phases', 2),
($course_id, 'Requirements Engineering', 'Gathering and analyzing requirements', 3),
($course_id, 'Software Design Principles', 'Design patterns and architecture', 4),
($course_id, 'Testing Methodologies', 'Different types of testing', 5),
($course_id, 'Agile Development', 'Agile principles and practices', 6),
($course_id, 'Project Management', 'Managing software projects', 7),
($course_id, 'Code Quality', 'Writing clean and maintainable code', 8),
($course_id, 'Software Maintenance', 'Maintaining and updating software', 9),
($course_id, 'Future Trends', 'Emerging trends in software engineering', 10)";

if ($conn->query($sql)) {
    echo "Sample class sections added successfully<br>";
} else {
    echo "Error adding sample class sections: " . $conn->error . "<br>";
}

// Get the first two section IDs
$result = $conn->query("SELECT id FROM cms2024_class_sections WHERE course_id = $course_id ORDER BY section_order LIMIT 2");
$sections = $result->fetch_all(MYSQLI_ASSOC);

if (count($sections) >= 2) {
    // Add sample materials
    $sql = "INSERT INTO `cms2024_section_materials` (`section_id`, `title`, `type`, `url`, `description`) VALUES
    ({$sections[0]['id']}, 'Introduction to Software Engineering', 'video', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 'Overview of software engineering concepts'),
    ({$sections[0]['id']}, 'Software Engineering Basics', 'document', 'materials/se_intro.pdf', 'Basic concepts and terminology'),
    ({$sections[1]['id']}, 'SDLC Overview', 'video', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 'Understanding the software development lifecycle'),
    ({$sections[1]['id']}, 'SDLC Documentation', 'document', 'materials/sdlc.pdf', 'Detailed documentation of SDLC phases')";

    if ($conn->query($sql)) {
        echo "Sample materials added successfully<br>";
    } else {
        echo "Error adding sample materials: " . $conn->error . "<br>";
    }
}

echo "<br>Setup complete. You can now <a href='admin/manage_course_content.php?id=$course_id'>manage course content</a>.";
?> 