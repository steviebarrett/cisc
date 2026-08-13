<?php
$title = 'Sruth nan Gàidheal | Gaelstream';
$headerTitle = 'Home';

$kw = trim((string)($params['q'] ?? ''));

$activeNav = 'home';
$bodyClass = 'page-homepage';

?>

<section class="hero">
    <div class="hero-mosaic-base"></div>
    <div class="hero-gradient-overlay"></div>
    <div class="hero-content">
        <img class="hero-logo-mark" src="<?= e(base_path('/assets/images/gaelstream-shape.svg')) ?>" alt="Gaelstream">
        <h1 class="hero-title">Cruinneachadh Beul-aithris Ghàidhlig Cheap Breatuinn &middot; Cape Breton Gaelic Folklore Project</h1>
        <img class="hero-map" src="<?= e(base_path('/assets/images/gaelstream-map.svg')) ?>" alt="Map of Nova Scotia and Cape Breton">
        <h4 style="color: white">Tha sinn mothachail air mearachdan dàta 's a' ghoireas seo agus tha sinn ag obair gus an ceartachadh</h4>
        <h4 style="color:white;">We are aware of some data errors in this resource and are actively working to correct them</h4>
        <p class="hero-stats">2,151 recordings from 161 voices across Cape Breton</p>
        <div class="hero-cta-row">
            <a href="<?= e(base_path('/map')) ?>" class="hero-cta-primary">Rannsaich am mapa | Explore the Map</a>
            <a class="hero-cta-primary" href="<?= e(base_path('/recordings')) ?>">
                <i data-lucide="search" class="icon-md" aria-hidden="true"></i>
                Rannsaich a’ chruinneachadh | Search the Recordings
            </a>
        </div>
    </div>
</section>

<section class="featured-informants">
    <h2 class="section-heading">Bhon a’ chruinneachadh | From the collection</h2>

    <?php $featuredInformants = is_array($featuredInformants ?? null) ? $featuredInformants : []; ?>
    <div class="informant-row">
        <?php foreach ($featuredInformants as $fi): ?>
        <?php
                $informantId = trim((string)($fi['informant_id'] ?? ''));
                if ($informantId === '') {
                    continue;
                }

                $firstName = trim((string)($fi['first_name'] ?? ''));
                $lastName = trim((string)($fi['last_name'] ?? ''));
                $name = trim($firstName . ' ' . $lastName);

                if ($name === '') {
                    $gaelicName = trim((string)(($fi['ainm'] ?? '') . ' ' . ($fi['cinneadh'] ?? '')));
                    $name = $gaelicName !== '' ? $gaelicName : $informantId;
                }

                $community = trim((string)($fi['community_origin_canada'] ?? ''));
                if ($community === '') {
                    $community = trim((string)($fi['county'] ?? ''));
                }

                $imageFilename = trim((string)($fi['image_filename'] ?? ''));
                $photoStyle = '';
                if ($imageFilename !== '') {
                    $photoUrl = base_path('/media/informants/' . rawurlencode($imageFilename));
                    $photoStyle = 'background-image: url(\'' . e($photoUrl) . '\')';
                }

                $informantUrl = base_path('/informants/' . rawurlencode($informantId));
                $recordingCount = (int)($fi['recording_count'] ?? 0);
                ?>
        <a class="informant-card" href="<?= e($informantUrl) ?>">
            <div class="informant-photo" <?= $photoStyle !== '' ? ' style="' . $photoStyle . '"' : '' ?>></div>
            <div class="informant-name"><?= e($name) ?></div>
            <div class="informant-community"><?= e($community) ?></div>
            <div class="informant-count"><?= number_format($recordingCount) ?> recordings</div>
        </a>
        <?php endforeach; ?>

    </div>
</section>

<section class="featured-recordings related-section">
    <h2 class="section-heading related-heading">Bhon a’ chruinneachadh | From the collection</h2>

    <?php $featuredRecordings = is_array($featuredRecordings ?? null) ? $featuredRecordings : []; ?>
    <div class="related-row">
        <?php if (!empty($featuredRecordings)): ?>
        <?php
            $cardClasses = ['mini-card-story', 'mini-card-custom', 'mini-card-song'];
            foreach ($featuredRecordings as $idx => $recording):
                $className = $cardClasses[$idx % count($cardClasses)];
                $recordingId = trim((string)($recording['recording_id'] ?? ''));
                if ($recordingId === '') {
                    continue;
                }

                $recordingTitle = trim((string)($recording['title'] ?? ''));
                if ($recordingTitle === '') {
                    $recordingTitle = $recordingId;
                }

                $recordingUrl = base_path('/recordings/' . rawurlencode($recordingId));
                $metaParts = [];
                $recordingDate = trim((string)($recording['recording_date'] ?? ''));
                $recordingGenre = trim((string)($recording['genre_name'] ?? ''));
                $recordingInformant = trim((string)(($recording['informant_first'] ?? '') . ' ' . ($recording['informant_last'] ?? '')));

                if ($recordingGenre !== '') $metaParts[] = $recordingGenre;
                if ($recordingInformant !== '') $metaParts[] = $recordingInformant;

                $metaText = implode(' | ', $metaParts);
        ?>
        <a class="mini-card <?= e($className) ?>" href="<?= e($recordingUrl) ?>">
            <span class="mini-card-title"><?= e($recordingTitle) ?></span>
            <?php if ($metaText !== ''): ?>
            <span class="mini-card-meta"><?= e($metaText) ?></span>
            <?php endif; ?>
        </a>
        <?php endforeach; ?>
        <?php else: ?>
        <a class="mini-card mini-card-song" href="<?= e(base_path('/recordings')) ?>">
            <span class="mini-card-title">Browse recordings</span>
            <span class="mini-card-meta">No featured recordings available</span>
        </a>
        <?php endif; ?>
    </div>
</section>

<section class="collection-intro">
    <h2 class="collection-intro-heading">Mun a’ Chruinneachadh | About the Collection</h2>

    <p class="collection-intro-text">Sruth nan Gàidheal (Gaelstream) is a digital archive of Scottish Gaelic oral traditions from Cape Breton, Nova Scotia. Drawing on materials held at St. Francis Xavier University, the collection preserves over 2,000 recordings of songs, stories, beliefs, proverbs, and customs from 161 tradition bearers across the island.</p>

    <p class="collection-intro-text">These recordings, gathered mostly between the late 1970s and early 1980s, capture a living tradition carried from the Scottish Highlands and Islands to Nova Scotia. Each voice connects Cape Breton to communities in the Scottish Gàidhealtachd – a bridge of language, music, and memory across the Atlantic.</p>

</section>