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
    <link rel="canonical" href="https://roicaster.com<?php echo $_SERVER['PHP_SELF']; ?>">
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
    <meta property="og:title" content="YieldGlass | Investment Tools">
    <meta property="og:description" content="Calculate your property profits in seconds.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://roicaster.com">
    <meta charset="UTF-8">
    <link rel="stylesheet" href="/style.css">
    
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

        /* Blog Directory Grid Layout */
        .blog-grid { 
            display: grid; 
            gap: 25px; 
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); 
            width: 100%;
            max-width: 1000px; 
            margin: 40px auto; 
        }
        .blog-card { 
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            padding: 28px; 
            border-radius: 24px; 
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), border-color 0.3s; 
        }
        .blog-card:hover { 
            transform: translateY(-5px); 
            border-color: var(--accent-color);
        }
        .blog-card h2 { 
            margin: 10px 0 15px 0; 
            font-size: 1.5rem; 
            color: #fff; 
            line-height: 1.3; 
        }
        .blog-card p { 
            color: #94a3b8; 
            line-height: 1.6; 
            font-size: 0.95rem; 
            margin-bottom: 20px; 
        }
        .blog-card a { 
            color: var(--accent-color); 
            text-decoration: none; 
            font-weight: 700; 
            display: inline-block; 
        }
        .blog-card a:hover { text-decoration: underline; }

        /* Single Post Article View Structure (Inherits Glass Canvas) */
        .article-content { 
            width: 100%;
            max-width: 800px; 
            margin: 20px auto 60px auto; 
            background: var(--glass-bg);
            backdrop-filter: blur(25px);
            border: 1px solid var(--glass-border);
            padding: 50px; 
            border-radius: 24px; 
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            box-sizing: border-box;
        }
        
        /* Overriding the global -webkit transparent text clip bug */
        .article-content h1 { 
            font-size: 2.5rem !important; 
            font-weight: 800;
            line-height: 1.2; 
            margin-top: 0; 
            margin-bottom: 25px; 
            text-align: left;
            background: none !important;
            -webkit-background-clip: initial !important;
            -webkit-text-fill-color: #ffffff !important; 
            color: #ffffff !important;
            letter-spacing: -0.5px;
        }
        
        /* Post Content Body Styles */
        .post-body { 
            font-size: 1.1rem; 
            line-height: 1.8; 
            color: #cbd5e1; 
        }
        .post-body p { margin-top: 0; margin-bottom: 24px; }
        
        /* Subheadings injected via JSON */
        .post-body h2 { 
            font-size: 1.6rem; 
            color: #fff; 
            margin-top: 45px; 
            margin-bottom: 15px; 
            font-weight: 700; 
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 8px;
        }
        .post-body h3 { 
            font-size: 1.3rem; 
            color: var(--accent-color); 
            margin-top: 30px; 
            margin-bottom: 12px; 
        }
        
        /* Interactive Anchors Inside Articles */
        .post-body a { 
            color: var(--accent-color); 
            text-decoration: underline; 
            text-underline-offset: 4px; 
            font-weight: 600; 
        }
        .post-body a:hover { filter: brightness(1.2); }
        
        /* Parsing Lists from JSON Data */
        .post-body ul, .post-body ol { margin-top: 0; margin-bottom: 24px; padding-left: 24px; color: #cbd5e1; }
        .post-body li { margin-bottom: 12px; }
        .post-body strong { color: #fff; font-weight: 600; }

        /* Responsive Mechanics for Mobile Media Queries */
        @media (max-width: 768px) {
            .article-content { padding: 30px 20px; border-radius: 16px; }
            .article-content h1 { font-size: 1.8rem !important; margin-bottom: 15px; }
            .post-body { font-size: 1rem; line-height: 1.7; }
        }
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