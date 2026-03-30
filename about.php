<?php
$pageTitle = 'Our Story';
require_once 'includes/header.php';
?>

<div class="page-hero">
    <div class="container page-hero-content">
        <div class="breadcrumb">
            <a href="index.php">Home</a>
            <span class="breadcrumb-sep">›</span>
            <span>Our Story</span>
        </div>
        <span class="section-label">Est. 2017 — Cairo, Egypt</span>
        <h1 class="section-title">Born from a Love of Flowers</h1>
    </div>
</div>

<!-- INTRO -->
<section style="padding:5rem 0">
    <div class="container">
        <div class="about-intro">
            <div class="about-img-wrap">
                <div class="img-placeholder" style="width:100%;aspect-ratio:4/5;font-size:12rem;background:linear-gradient(135deg,#1a1015,#2d1b20);display:flex;align-items:center;justify-content:center;border-radius:var(--radius-lg)">🌹</div>
                <div class="about-quote">
                    "Every flower is a soul blossoming in nature — we just bring that soul to your doorstep."
                    <cite>— Sara Nour, Founder</cite>
                </div>
            </div>
            <div>
                <span class="section-label">Our Story</span>
                <h2 class="section-title">From a Balcony Garden to Cairo's Finest Boutique</h2>
                <div class="divider-gold"></div>
                <p style="font-family:var(--font-accent);font-size:1.1rem;color:var(--text-muted);line-height:1.9;margin-bottom:1.5rem">
                    Florista was born in 2017 when our founder Sara Nour began arranging flowers from her rooftop garden in Zamalek. What started as a passion gifted to neighbors and friends quickly became Cairo's most talked-about floral boutique.
                </p>
                <p style="font-family:var(--font-accent);font-size:1.1rem;color:var(--text-muted);line-height:1.9;margin-bottom:2rem">
                    Today, we work with premium farms across Egypt and Europe to source only the finest blooms, crafting arrangements that tell stories — of love, celebration, sympathy, and beauty.
                </p>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:2rem">
                    <?php
                    $milestones = [
                        ['2017','Founded in Zamalek, Cairo'],
                        ['2019','Opened our first boutique'],
                        ['2022','Launched online delivery'],
                        ['2025','2,400+ happy clients'],
                    ];
                    foreach ($milestones as $m):
                    ?>
                    <div style="padding:1rem;background:var(--dark3);border:1px solid var(--border);border-radius:var(--radius)">
                        <span style="font-family:var(--font-display);font-size:1.3rem;color:var(--gold);display:block"><?= $m[0] ?></span>
                        <span style="font-size:0.85rem;color:var(--text-muted)"><?= $m[1] ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <a href="products.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-leaf"></i> Explore Our Collection
                </a>
            </div>
        </div>
    </div>
</section>

<!-- VALUES -->
<section style="padding:5rem 0;background:var(--dark)">
    <div class="container">
        <div class="section-header center">
            <span class="section-label">What Drives Us</span>
            <h2 class="section-title">Our Values</h2>
            <div class="divider-gold"></div>
        </div>
        <div class="features-grid">
            <?php
            $values = [
                ['fas fa-seedling','Sustainability','We partner with eco-conscious farms that practice responsible growing, ensuring our beauty doesn\'t cost the earth.'],
                ['fas fa-paint-brush','Artistry','Each arrangement is a work of art, created by certified florists who treat every bloom as a brushstroke.'],
                ['fas fa-heart','Emotion','We believe flowers speak the language of the heart. We help you express what words sometimes cannot.'],
                ['fas fa-star','Excellence','From sourcing to delivery, every step is held to the highest standard. Anything less is unacceptable.'],
            ];
            foreach ($values as $v):
            ?>
            <div class="feature-card">
                <div class="feature-icon"><i class="<?= $v[0] ?>"></i></div>
                <h4 class="feature-title"><?= $v[1] ?></h4>
                <p class="feature-desc"><?= $v[2] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- TEAM -->
<section style="padding:5rem 0">
    <div class="container">
        <div class="section-header center">
            <span class="section-label">The Hands Behind the Blooms</span>
            <h2 class="section-title">Meet Our Team</h2>
            <div class="divider-gold"></div>
        </div>
        <div class="team-grid">
            <?php
            $team = [
                ['S','Sara Nour','Founder & Lead Florist','8 years of floral artistry'],
                ['K','Karim Fahmy','Head of Design','Specialized in wedding arrangements'],
                ['N','Nadia Hassan','Customer Experience','Making every order magical'],
            ];
            foreach ($team as $member):
            ?>
            <div class="team-card">
                <div class="team-photo-placeholder"><?= $member[0] ?></div>
                <div class="team-info">
                    <h4 class="team-name"><?= $member[1] ?></h4>
                    <span class="team-role"><?= $member[2] ?></span>
                    <p style="font-size:0.82rem;color:var(--text-muted);margin-top:0.5rem"><?= $member[3] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- STATS -->
<section style="padding:4rem 0;background:var(--dark3);border-top:1px solid var(--border);border-bottom:1px solid var(--border)">
    <div class="container">
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:2rem;text-align:center">
            <?php
            $stats = [['500','+','Arrangements Created'],['2400','+','Happy Clients'],['8','yr','Experience'],['98','%','Satisfaction Rate']];
            foreach ($stats as $s):
            ?>
            <div>
                <div style="font-family:var(--font-display);font-size:3rem;color:var(--gold);font-weight:700">
                    <span data-count="<?= $s[0] ?>" data-suffix="<?= $s[1] ?>">0<?= $s[1] ?></span>
                </div>
                <div style="font-size:0.85rem;color:var(--text-muted);letter-spacing:0.1em;text-transform:uppercase;margin-top:0.3rem"><?= $s[2] ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>