<?php

// Load the function file
require_once 'functions.php';

// Load it again to test require_once
require_once 'functions.php';


// Store all featured courses
$featuredCourses = [

    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS, and website design.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3",
        "alt" => "Computer used for web development",
        "category" => [
            "Name" => "Programming",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ],
        "link" => "https://www.w3schools.com/html/"
    ],

    [
        "title" => "Mathematics",
        "description" => "Practice mathematics and solve problems.",
        "image" => "https://images.unsplash.com/photo-1509228468518-180dd4864904",
        "alt" => "Mathematics study and calculations",
        "category" => [
            "Name" => "Education",
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ],
        "link" => "https://www.khanacademy.org/math"
    ],

    [
        "title" => "Science",
        "description" => "Explore science and technology topics.",
        "image" => "https://images.unsplash.com/photo-1532094349884-543bc11b234d",
        "alt" => "Science laboratory equipment",
        "category" => [
            "Name" => "Science",
            "Level" => "Beginner",
            "Length" => "8 weeks"
        ],
        "link" => "https://www.khanacademy.org/science"
    ]

];


// Task 3 and Task 4: Call reusable functions

$beginnerCourses = getCoursesByLevel(
    $featuredCourses,
    "Beginner"
);

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>
