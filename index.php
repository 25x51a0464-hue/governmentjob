<?php
include 'navbar.php';
?>

<div class="container">
    <?php if(isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true): ?>
        <div class="alert alert-success">
            Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>! 👋
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            🌍 Join the movement! <a href="register.php">Register now</a> to learn about water recycling.
        </div>
    <?php endif; ?>
    
    <div class="card">
        <h1>♻️ Electronic Water Recycling Systems</h1>
        <p style="font-size: 1.2rem; color: #d9534f;">
            <strong>Critical Issue:</strong> These systems remain significantly UNDERDEVELOPED in many countries.
        </p>
        <p>Modern electronic water recycling systems use sensors, IoT, and automated filtration to treat and reuse wastewater. Despite their potential, adoption remains low due to high costs, lack of infrastructure, and limited awareness.</p>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number" data-target="80">0</div>
            <div>Countries lacking advanced recycling</div>
            <small>% of developing nations</small>
        </div>
        <div class="stat-card">
            <div class="stat-number" data-target="700">0</div>
            <div>Million people affected by water scarcity</div>
        </div>
        <div class="stat-card">
            <div class="stat-number" data-target="15">0</div>
            <div>% adoption rate in developing regions</div>
        </div>
    </div>
    
    <div class="card">
        <h2>📊 Why Underdeveloped?</h2>
        <ul style="margin-left: 2rem;">
            <li>💸 High initial investment ($500k - $2M per plant)</li>
            <li>⚡ Inconsistent electricity supply for electronic components</li>
            <li>🔧 Lack of skilled technicians for IoT/sensor maintenance</li>
            <li>📉 Low public awareness & political will</li>
            <li>🏗️ Outdated water infrastructure in many nations</li>
        </ul>
    </div>
    
    <div class="card">
        <h2>🌊 The Solution</h2>
        <p>Affordable modular systems + solar-powered electronics + community training programs can bridge the gap. Countries like Singapore & Israel have succeeded - it's time for global adoption!</p>
        <?php if(!isset($_SESSION['user_logged_in'])): ?>
            <a href="register.php" class="btn">Join as Advocate →</a>
        <?php endif; ?>
    </div>
</div>

<footer>
    <p>&copy; <span id="current-year"></span> AquaRecycle Initiative | Advocating for electronic water recycling systems worldwide</p>
</footer>
</body>
</html>