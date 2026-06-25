<?php
// 1. Get the slug from the URL
$slug = isset($_GET['slug']) ? $_GET['slug'] : '';

// 2. Load the JSON data
$json_data = file_get_contents('blog_data/posts.json');
$posts = json_decode($json_data, true);

// 3. Find the matching post
$current_post = null;
foreach ($posts as $post) {
    if ($post['slug'] === $slug) {
        $current_post = $post;
        break;
    }
}

// 4. If post not found, redirect or show 404
if (!$current_post) {
    header("HTTP/1.0 404 Not Found");
    echo "<h1>Article not found</h1>";
    exit;
}

// 5. Set Dynamic SEO Variables for header.php
$page_title = $current_post['title'] . " - Roicaster";
$meta_description = $current_post['meta_description'];
$canonical_url = "https://roicaster.com/blog/" . $current_post['slug'];

include 'header.php';
?>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "<?php echo htmlspecialchars($current_post['title']); ?>",
  "author": {
    "@type": "Organization",
    "name": "<?php echo htmlspecialchars($current_post['author']); ?>"
  },
  "datePublished": "<?php echo htmlspecialchars($current_post['publish_date']); ?>",
  "description": "<?php echo htmlspecialchars($current_post['meta_description']); ?>"
}
</script>

<div class="main-layout" style="padding-top: 40px;">
    <article class="article-content">
        <p style="color: #666; font-size: 0.9rem;">
            Published on <?php echo date("F j, Y", strtotime($current_post['publish_date'])); ?> 
            by <?php echo htmlspecialchars($current_post['author']); ?>
        </p>
        
        <h1 style="margin-bottom: 30px; font-size: 2.5rem; line-height: 1.2;">
            <?php echo htmlspecialchars($current_post['title']); ?>
        </h1>
        
        <div class="post-body">
            <?php echo $current_post['content']; ?>
        </div>
        
        <div style="margin-top: 50px; padding: 20px; background: #f8f9fa; border-radius: 8px;">
            <h3>Ready to run the numbers?</h3>
            <p>Put this knowledge to use with our free <a href="/index.php">ROI Calculator</a> or <a href="/mortgage.php">Mortgage Calculator</a>.</p>
        </div>
    </article>
</div>

</body>
</html>