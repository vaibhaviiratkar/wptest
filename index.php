<?php
require 'config/db.php';

$tabs = $conn->query("
SELECT *
FROM tabs
ORDER BY id
");
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <section class="section-wrapper">
        <div class="container">
            <!-- Header -->
            <div class="text-center mb-5">
                <h1>DelphianLogic in Action</h1>
                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo</p>
            </div>

            <!-- DESKTOP LAYOUT -->
            <div class="row desktop-layout">
                <!-- Left Panel - Tabs -->
                <div class="col-md-2 tab-panel">
                    <?php
                        $first = true;
                        while($tab = $tabs->fetch_assoc()){
                    ?>
                        <div class="tab-item <?= $first ? 'active' : '' ?>" data-id="<?= $tab['id'] ?>">
                            <img src="assets/images/<?= $tab['icon'] ?>" width="40" alt="<?= $tab['title'] ?>">
                            <span><?= $tab['title'] ?></span>
                        </div>
                        <?php
                        $first = false;
                        }
                        
                        // Reset pointer for mobile layout
                        $tabs->data_seek(0);
                    ?>
                </div>

                <!-- Middle Panel - Slider Content -->
                <div class="col-md-5 slider-panel">
                    <div id="contentSlider"></div>
                </div>

                <!-- Right Panel - Image -->
                <div class="col-md-5 image-panel">
                    <div id="imageBox">
                        <img src="" alt="Feature image">
                    </div>
                </div>
            </div>

            <!-- MOBILE LAYOUT - ACCORDION -->
            <div class="mobile-layout">
                <?php
                    while($tab = $tabs->fetch_assoc()){
                        $slides = $conn->query("
                            SELECT *
                            FROM slides
                            WHERE tab_id=".$tab['id']."
                            ORDER BY sort_order
                        ");
                        
                        $isFirst = ($tab['id'] == 1) ? true : false;
                ?>
                <div class="mobile-card">
                    <div class="mobile-accordion-header <?= $isFirst ? 'active' : '' ?>" data-tab-id="<?= $tab['id'] ?>">
                        <div class="d-flex align-items-center">
                            <img src="assets/images/<?= $tab['icon'] ?>" width="40" alt="<?= $tab['title'] ?>" class="me-3">
                            <strong><?= $tab['title'] ?></strong>
                        </div>
                        <span class="accordion-icon">
                            <?= $isFirst ? '−' : '+' ?>
                        </span>
                    </div>

                    <div class="mobile-accordion-body" style="<?= $isFirst ? '' : 'display:none;' ?>">
                        <div class="mobile-slider">
                            <?php while($slide = $slides->fetch_assoc()){ ?>
                            <div class="mobile-slide" style="background-image:url('assets/images/<?= $slide['image'] ?>');">
                                <div class="mobile-overlay">
                                    <div class="badge-box">
                                        <?= $slide['badge'] ?>
                                    </div>
                                    <h3><?= $slide['title'] ?></h3>
                                    <a href="#"><?= $slide['button_text'] ?></a>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <?php
                    }
                ?>
            </div>
        </div>
    </section>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <script src="assets/js/main.js"></script>

</body>

</html>