<?php
/**
 * Convert a number of weeks into correctly formatted text.
 * Example: 1 becomes "1 week"; 6 becomes "6 weeks".
 */
function formatDuration($weeks) {
    $weeks = (int) $weeks;
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

/**
 * Return only courses matching the requested level.
 */
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

/**
 * Return a list of course titles with their lengths.
 * Example: "Web Development (6 weeks)".
 */
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
        $courses
    );
}

/**
 * Add the week lengths of all courses and return the total.
 * Casting "6 weeks" to an integer gives 6, as shown in the workshop.
 */
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );
}
