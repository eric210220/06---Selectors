<?php
require 'db.php';

// Helper: escape every value printed in the HTML (prevents XSS)
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Whitelist of valid categories (slug => label)
$categories = [
    'web'      => 'Web',
    'networks' => 'Networks',
    'systems'  => 'Systems',
];

// Read and validate the filter. Anything not in the whitelist means "All"
$category = isset($_GET['category']) && is_string($_GET['category']) ? $_GET['category'] : '';
if (!array_key_exists($category, $categories)) {
    $category = '';
}

$courses = [];
$error   = '';

try {
    $sql = 'SELECT id, title, category, level, featured, price, url, description FROM courses';

    if ($category !== '') {
        // Prepared statement: the value never gets concatenated into the SQL
        $stmt = $pdo->prepare($sql . ' WHERE category = :category ORDER BY title');
        $stmt->execute([':category' => $category]);
    } else {
        $stmt = $pdo->query($sql . ' ORDER BY title');
    }

    $courses = $stmt->fetchAll();
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    $error = 'We could not load the courses. Please try again later.';
}

$total = count($courses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Course catalog</title>
    <link rel="stylesheet" href="styles.css">
    <script src="script.js" defer></script>
</head>
<body>

<header>
    <div class="wrap">
        <h1>Course catalog</h1>

        <nav aria-label="Filter by category">
            <a href="index.php" <?= $category === '' ? 'aria-current="page"' : '' ?>>All</a>
            <?php foreach ($categories as $slug => $label): ?>
                <a href="index.php?category=<?= e($slug) ?>"
                   <?= $category === $slug ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>

        <!-- These controls only make sense with JavaScript, so they start hidden -->
        <div class="tools" data-js-only hidden>
            <label for="search">Search by title</label>
            <input type="search" id="search" placeholder="Type to filter...">
            <button type="button" id="sort-price">Sort by price &uarr;</button>
            <button type="button" id="theme-toggle" aria-pressed="false">Dark mode</button>
        </div>
    </div>
</header>

<main>
    <div class="wrap">
        <p id="counter" aria-live="polite">Showing <?= $total ?> of <?= $total ?> courses</p>

        <?php if ($error !== ''): ?>
            <p class="message error" role="alert"><?= e($error) ?></p>
        <?php elseif ($total === 0): ?>
            <p class="message">No courses found.</p>
        <?php endif; ?>

        <section id="catalog" aria-label="Courses">
            <?php foreach ($courses as $course): ?>
                <article data-category="<?= e($course['category']) ?>"
                         data-price="<?= e($course['price']) ?>"
                         <?= $course['featured'] ? 'class="featured"' : '' ?>>
                    <h2><?= e($course['title']) ?></h2>
                    <p><?= e($course['description']) ?></p>
                    <span class="level"><?= e(ucfirst($course['level'])) ?></span>
                    <span class="price"><?= e(number_format((float) $course['price'], 2)) ?> &euro;</span>
                    <?php if ($course['featured']): ?>
                        <span class="badge">Featured</span>
                    <?php endif; ?>
                    <a href="<?= e($course['url']) ?>">More info</a>
                </article>
            <?php endforeach; ?>
        </section>

        <p id="no-results" class="message" hidden>No courses match your search.</p>
    </div>

    <section id="faq" class="wrap" aria-labelledby="faq-title">
        <h2 id="faq-title">Frequently asked questions</h2>

        <div class="faq-item">
            <h3><button type="button" class="faq-question" aria-expanded="true" aria-controls="faq-1">How do I enrol?</button></h3>
            <div id="faq-1" class="faq-answer"><p>Open the course page with "More info" and follow the instructions there.</p></div>
        </div>
        <div class="faq-item">
            <h3><button type="button" class="faq-question" aria-expanded="true" aria-controls="faq-2">Are the PDF materials free?</button></h3>
            <div id="faq-2" class="faq-answer"><p>Yes. Links marked with PDF open a downloadable document.</p></div>
        </div>
        <div class="faq-item">
            <h3><button type="button" class="faq-question" aria-expanded="true" aria-controls="faq-3">What do the levels mean?</button></h3>
            <div id="faq-3" class="faq-answer"><p>Beginner needs no prior knowledge; advanced assumes you have worked with the topic before.</p></div>
        </div>
    </section>
</main>

<footer>
    <div class="wrap">
        <p>Practice: advanced CSS selectors, JavaScript and PHP + MySQL.</p>
    </div>
</footer>

</body>
</html>
