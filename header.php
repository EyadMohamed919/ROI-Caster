<!DOCTYPE html>
<html lang="en">
<head>
    <?php
    $protocol = "https://";
    $domain = $_SERVER['HTTP_HOST'];
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    
    $clean_path = str_replace('/index.php', '/', $path);
    $canonical_url = $protocol . $domain . $clean_path;
    ?>
    <script type="application/ld+json">
    {
    "@context": "https://schema.org",
    "@type": "SoftwareApplication",
    "name": "YieldGlass Property Calculator",
    "operatingSystem": "All",
    "applicationCategory": "FinanceApplication",
    "offers": {
        "@type": "Offer",
        "price": "0",
        "priceCurrency": "USD"
    },
    "description": "Calculate real estate ROI, rental yield, and mortgage payments instantly with our glassy financial tools."
    }
    </script>   
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical_url); ?>" />

    <meta name="description" content="Professional real estate yield and mortgage calculators for investors. Get instant ROI reports with our modern financial tools.">
    <meta name="keywords" content="rental yield calculator, real estate ROI, mortgage calculator 2026, property investment tool">
    <link rel="canonical" href="https://yourdomain.com<?php echo $_SERVER['PHP_SELF']; ?>">
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
    <meta property="og:title" content="YieldGlass | Investment Tools">
    <meta property="og:description" content="Calculate your property profits in seconds.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://yourdomain.com">
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ROI Caster | Real Estate Tools</title>
    <style>
        /* [Existing CSS from previous response here] */
        
        .main-nav {
            width: 100%;
            max-width: 1000px;
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            padding: 15px 30px;
            margin-bottom: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-sizing: border-box;
        }
        .nav-logo { font-weight: 800; font-size: 1.2rem; color: #fff; text-decoration: none; }
        .nav-links { display: flex; gap: 20px; }
        .nav-item { 
            color: #94a3b8; 
            text-decoration: none; 
            font-size: 0.9rem; 
            transition: 0.3s;
        }
        .nav-item:hover, .nav-item.active { color: var(--accent-color); }
    </style>
</head>
<body>
<div class="bg-visual"><div class="blob"></div></div>

<nav class="main-nav">
    <a href="index.php" class="nav-logo">ROI Caster</a>
    <div class="nav-links">
        <a href="index.php" class="nav-item">Yield</a>
        <a href="mortgage.php" class="nav-item">Mortgage</a>
        <a href="appreciation.php" class="nav-item">Appreciation</a>
    </div>
</nav>