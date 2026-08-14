<?php
$title = trim(($composer['first_name'] ?? '') . ' ' . ($composer['last_name'] ?? '')) ?: $composer['composer_id'];

$bodyClass = 'page-informant-detail';
$fullWidth = true;

$nameGaelic = trim((string)(($composer['ainm'] ?? '') . ' ' . ($composer['cinneadh'] ?? '')));

$patronymic = $composer['patronymic'] ?? $nameGaelic;
$nameEnglish = trim((string)(($composer['first_name'] ?? '') . ' ' . ($composer['last_name'] ?? '')));

$biographyHtml = $composer['biography_html'] ?? '';

$recordingCount = is_array($recs ?? null) ? count($recs) : 0;

$genreClassMap = [
        'belief' => 'genre-belief',
        'biography' => 'genre-biography',
        'custom' => 'genre-custom',
        'expression' => 'genre-expression',
        'prayer' => 'genre-prayer',
        'rhyme' => 'genre-rhyme',
        'song' => 'genre-song',
        'story' => 'genre-story',
        'proverb' => 'genre-proverb',
];
?>

<div class="page-container">
    <div class="mb-3">
        <a href="<?= e(base_path('/recordings')) ?>">&larr; Back to recordings</a>
    </div>


    <h1>Bàrd</h1>

    <div class="profile-header">

        <div class="profile-info-column">
            <div class="name-block">
                <?php if ($patronymic !== ''): ?>
                    <h1 class="name-gaelic"><?= e($patronymic) ?></h1>
                <?php endif; ?>
                <p class="name-english"><?= e($nameEnglish) ?></p>
            </div>

            <div class="metadata-pairs">
                <?php if (!empty($nameGaelic)): ?>
                    <div class="metadata-pair">
                        <span class="metadata-label">Ainm Gàidhlig | Gaelic Name</span>
                        <span class="metadata-value"><?= e(trim((string)$nameGaelic)) ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($composer['maiden_name'])): ?>
                    <div class="metadata-pair">
                        <span class="metadata-label">Ainm-baistidh | Maiden name</span>
                        <span class="metadata-value"><?= e(trim((string)$composer['maiden_name'])) ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($composer['location_community'])): ?>
                    <div class="metadata-pair">
                        <span class="metadata-label">Coimhearsnachd | Community</span>
                        <span class="metadata-value"><?= e(trim((string)$composer['location_community'])) ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($composer['location_county'])): ?>
                    <div class="metadata-pair">
                        <span class="metadata-label">Siorramachd | County</span>
                        <span class="metadata-value"><?= e(trim((string)$composer['location_county'])) ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($composer['tradition_scotland'])): ?>
                    <div class="metadata-pair">
                        <span class="metadata-label">Dualchas | Tradition (Scotland)</span>
                        <span class="metadata-value"><?= e(trim((string)$composer['tradition_scotland'])) ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($composer['dates_raw'])): ?>
                    <div class="metadata-pair">
                        <span class="metadata-label">Cinn-latha | Dates</span>
                        <span class="metadata-value"><?= e((string)$composer['dates_raw']) ?></span>
                    </div>
                <?php endif; ?>
            </div>


            <?php if (trim($biographyHtml) !== ''): ?>
                <div class="biography-section">
                    <h2 class="section-heading">Eachdraidh-bheatha | Biography</h2>
                    <div class="biography-text">
                        <?= $biographyHtml ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($recs)): ?>
                <div class="recordings-section">
                    <h2 class="section-heading">Claraidhean | Recordings (<?= number_format($recordingCount) ?>)</h2>
                    <div class="recording-list">
                        <?php foreach ($recs as $r): ?>
                            <?php
                            $recId = trim((string)($r['recording_id'] ?? ''));
                            $recTitle = trim((string)($r['title'] ?? ''));
                            if ($recTitle === '') {
                                $recTitle = $recId;
                            }
                            $genreName = trim((string)($r['genre_name'] ?? ''));
                            $genreLower = mb_strtolower($genreName);
                            $genreClass = '';
                            foreach ($genreClassMap as $needle => $className) {
                                if ($genreLower !== '' && str_contains($genreLower, $needle)) {
                                    $genreClass = $className;
                                    break;
                                }
                            }
                            $recUrl = base_path('/recordings/' . rawurlencode($recId));
                            $meta = trim((string)($r['recording_date'] ?? ''));
                            if ($genreName !== '') {
                                $meta .= ($meta !== '' ? ' · ' : '') . $genreName;
                            }
                            ?>
                            <div class="recording-item <?= e($genreClass) ?>">
                                <div class="recording-content">
                                    <div class="recording-info">
                                        <a href="<?= e($recUrl) ?>" class="recording-title"><?= e($recTitle) ?></a>
                                        <?php if ($meta !== ''): ?>
                                            <span class="recording-meta"><?= e($meta) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <span class="recording-id"><?= e($recId) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>

</div>