<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="main-content-wrapper">
        <!-- Main Left Content -->
        <div class="left-content">
            
            <!-- Top Section: Lead News (Left) + Top Stories List (Right) -->
            <div class="lead-section">
                <!-- Big Lead News -->
                <div class="lead-news-main">
                    <?php
                    $lead_sql = "SELECT * FROM news WHERE is_featured=1 ORDER BY id DESC LIMIT 1";
                    $lead_res = $conn->query($lead_sql);
                    
                    if ($lead_res->num_rows > 0) {
                        $lead = $lead_res->fetch_assoc();
                        $img = $lead['image'] ? $lead['image'] : "https://via.placeholder.com/800x450";
                    ?>
                    <a href="news.php?id=<?php echo $lead['id']; ?>">
                        <img src="<?php echo $img; ?>" alt="Lead News">
                        <h2><?php echo $lead['title']; ?></h2>
                        <p><?php echo substr(strip_tags($lead['content']), 0, 250); ?>...</p>
                    </a>
                    <?php } ?>
                </div>

                <!-- Right Side List of Top Section -->
                <div class="top-stories-list">
                    <?php
                    // Fetch 4 items excluding the lead one
                    $exclude_id = isset($lead['id']) ? $lead['id'] : 0;
                    $list_sql = "SELECT * FROM news WHERE id != $exclude_id ORDER BY id DESC LIMIT 4";
                    $list_res = $conn->query($list_sql);
                    
                    while($item = $list_res->fetch_assoc()):
                        $img = $item['image'] ? $item['image'] : "https://via.placeholder.com/90x60";
                    ?>
                    <div class="small-news-item">
                        <img src="<?php echo $img; ?>" alt="Thumb">
                        <a href="news.php?id=<?php echo $item['id']; ?>">
                            <h4><?php echo $item['title']; ?></h4>
                        </a>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <!-- Second Row: 3 Column Grid -->
            <div class="news-grid-3-col">
                <?php
                // Fetch more news for the grid
                // Calculate offset: 1 lead + 4 list = 5 items already shown
                $grid_sql = "SELECT * FROM news WHERE id NOT IN (SELECT id FROM (SELECT id FROM news ORDER BY id DESC LIMIT 5) as sub) ORDER BY id DESC LIMIT 6";
                $grid_res = $conn->query($grid_sql);
                
                while($g_news = $grid_res->fetch_assoc()):
                    $img = $g_news['image'] ? $g_news['image'] : "https://via.placeholder.com/400x250";
                ?>
                <div class="grid-news-card">
                    <a href="news.php?id=<?php echo $g_news['id']; ?>">
                        <img src="<?php echo $img; ?>" alt="News">
                        <h3><?php echo $g_news['title']; ?></h3>
                    </a>
                </div>
                <?php endwhile; ?>
            </div>
            
            <!-- Category Sections (Politics, Sports, etc) can follow similar pattern -->

        </div> <!-- End Left Content -->

        <!-- Right Sidebar -->
        <div class="sidebar">
            <!-- Ad Box 1 -->
            <div class="ad-box">
                <!-- Using placeholder for Bashundhara Ad -->
                <img src="https://via.placeholder.com/300x100?text=Bashundhara+Group+Alert" alt="Ad">
            </div>

            <!-- Ad Box 2 -->
            <div class="ad-box">
                <!-- Using placeholder for Shwapno Ad -->
                <img src="https://via.placeholder.com/300x250?text=Shwapno+Home+Delivery" alt="Ad">
            </div>

             <!-- Ad Box 3 -->
             <div class="ad-box">
                <!-- Using placeholder for Deshbandhu Ad -->
                <img src="https://via.placeholder.com/300x150?text=Deshbandhu+Group" alt="Ad">
            </div>

            <!-- Tabbed Widget -->
            <div class="sidebar-widget">
                <div class="tab-header">
                    <div class="tab-btn active" onclick="openTab('latest')">সর্বশেষ</div>
                    <div class="tab-btn" onclick="openTab('popular')">সর্বাধিক পঠিত</div>
                </div>
                
                <div id="latest" class="tab-content-item">
                    <?php 
                    $latest_sidebar = $conn->query("SELECT * FROM news ORDER BY id DESC LIMIT 8");
                    while($l = $latest_sidebar->fetch_assoc()):
                    ?>
                    <div class="list-item-simple">
                        <a href="news.php?id=<?php echo $l['id']; ?>"><?php echo $l['title']; ?></a>
                    </div>
                    <?php endwhile; ?>
                </div>

                <div id="popular" class="tab-content-item" style="display:none;">
                    <?php 
                    $pop_sidebar = $conn->query("SELECT * FROM news ORDER BY views DESC LIMIT 8");
                    while($p = $pop_sidebar->fetch_assoc()):
                    ?>
                    <div class="list-item-simple">
                        <a href="news.php?id=<?php echo $p['id']; ?>"><?php echo $p['title']; ?></a>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <script>
            function openTab(tabName) {
                var i;
                var x = document.getElementsByClassName("tab-content-item");
                for (i = 0; i < x.length; i++) {
                    x[i].style.display = "none";  
                }
                document.getElementById(tabName).style.display = "block";  
                
                var btns = document.getElementsByClassName("tab-btn");
                for (i = 0; i < btns.length; i++) {
                    btns[i].className = btns[i].className.replace(" active", "");
                }
                event.currentTarget.className += " active";
            }
            </script>
            
            <!-- E-Paper Widget -->
             <div class="sidebar-widget">
                <img src="https://via.placeholder.com/300x400?text=Today's+Paper" style="width:100%; border:1px solid #ddd; padding:5px;">
             </div>

        </div> <!-- End Sidebar -->
    </div>
</div>

<?php include 'includes/footer.php'; ?>
