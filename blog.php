<?php
// Set SEO values for the main blog page
$page_title = "Real Estate Investing Blog | Roicaster";
$meta_description = "Learn how to calculate ROI, manage mortgages, and maximize your real estate investments.";
$canonical_url = "https://roicaster.com/blog";

include 'header.php';

// Read and decode the JSON file
$json_data = file_get_contents('articles.json');
$posts = json_decode($json_data, true);
?>

<div class="main-layout">
    <h1 style="text-align:center; padding: 40px 0;">Real Estate Knowledge Hub</h1>
    
    <div class="blog-grid">
        <?php foreach ($posts as $post): ?>
            <div class="blog-card">
                <p style="font-size: 0.8rem; color: #666;"><?php echo date("F j, Y", strtotime($post['publish_date'])); ?></p>
                <h2><?php echo htmlspecialchars($post['title']); ?></h2>
                <p><?php echo htmlspecialchars($post['excerpt']); ?></p>
                <a href="/blog/<?php echo htmlspecialchars($post['slug']); ?>">Read Article &rarr;</a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>