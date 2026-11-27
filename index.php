<?php
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Open-source projects, built together';
$stmt = db()->query("SELECT p.*, u.username, u.display_name FROM projects p JOIN users u ON u.id = p.owner_id WHERE p.visibility = 'public' ORDER BY p.stars_count DESC, p.updated_at DESC LIMIT 6");
$projects = $stmt->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-inner">
    <div>
      <span class="eyebrow">A home for open source</span>
      <h1>Good ideas deserve <span>open ground.</span></h1>
      <p class="hero-copy">Discover independent projects, meet the people building them, and find meaningful ways to contribute. OpenForge brings the open-source community into one welcoming place.</p>
      <div class="hero-actions"><a class="button button-primary" href="explore.php">Explore projects <span aria-hidden="true">↗</span></a><a class="button button-ghost" href="register.php">Join the community</a></div>
      <p class="small muted" style="color:#9caec3;margin-top:19px">Project discovery and collaboration, with Git repositories hosted by your chosen Git provider.</p>
    </div>
    <div class="hero-panel" aria-label="Illustration of open-source project cards">
      <div class="terminal-top"><span class="terminal-dot"></span><span class="terminal-dot"></span><span class="terminal-dot"></span><span class="terminal-title">openforge / explore</span></div>
      <div class="repo-row"><div class="repo-icon">⌘</div><div><strong>community-toolkit</strong><small>Useful tools, built in public</small></div><span class="repo-tag">OPEN</span></div>
      <div class="repo-row"><div class="repo-icon">◇</div><div><strong>learn-by-building</strong><small>Practical learning resources</small></div><span class="repo-tag">OPEN</span></div>
      <div class="repo-row"><div class="repo-icon">⌁</div><div><strong>small-web-projects</strong><small>Small ideas with real impact</small></div><span class="repo-tag">OPEN</span></div>
      <div class="code-lines"><span class="code-line"></span><span class="code-line"></span><span class="code-line"></span><span class="code-line"></span></div>
      <div class="terminal-bottom"><span>community-driven development</span><b>● building together</b></div>
    </div>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="section-heading"><div><span class="section-kicker">Made in the open</span><h2>Projects worth discovering</h2><p class="section-intro">A growing directory of tools, libraries, learning resources and experiments from independent builders.</p></div><a class="text-link" href="explore.php">Browse all projects ↗</a></div>
    <?php if ($projects): ?><div class="project-grid">
      <?php foreach ($projects as $project): ?>
        <article class="project-card"><div class="project-card-top"><span class="avatar"><?= e(initials($project['name'])) ?></span><div><h3><a href="<?= e(project_url($project)) ?>"><?= e($project['name']) ?></a></h3><span class="owner">by <a href="profile.php?u=<?= e($project['username']) ?>">@<?= e($project['username']) ?></a></span></div></div><p><?= e($project['summary']) ?></p><div class="topic-list"><?php foreach (array_slice(array_filter(array_map('trim', explode(',', $project['topics']))), 0, 3) as $topic): ?><span class="topic"><?= e($topic) ?></span><?php endforeach; ?></div><div class="project-meta"><span>☆ <?= number_format((int)$project['stars_count']) ?> stars</span><span class="provider-mark"><?= $project['provider']==='github'?'GitHub':'Codeberg' ?></span></div></article>
      <?php endforeach; ?></div>
    <?php else: ?><div class="empty-state"><strong>Your next favorite project could start here.</strong>No public projects have been listed yet. Create an account and add the first one.<br><a class="button button-primary" style="margin-top:18px" href="register.php">Create the first project</a></div><?php endif; ?>
  </div>
</section>
<section class="section dark-section" id="how-it-works">
  <div class="container"><span class="section-kicker">A simple way to begin</span><h2>From project idea to community.</h2><p class="section-intro">OpenForge helps people find a project, understand what it does and connect with the people behind it.</p><div class="steps-grid"><article class="step-card"><span class="step-no">01</span><h3>Bring your project</h3><p>Link a repository already hosted on GitHub or Codeberg and introduce what you are building.</p></article><article class="step-card"><span class="step-no">02</span><h3>Find your people</h3><p>Share the project page, collect stars, invite maintainers and welcome contributors.</p></article><article class="step-card"><span class="step-no">03</span><h3>Build in the open</h3><p>Use project discussions and issue tracking here, while code and Git operations stay with your Git provider.</p></article></div></div>
</section>
<section class="section" id="repository-model"><div class="container split-feature"><div><span class="section-kicker">Clear by design</span><h2>One community. Your choice of Git host.</h2><p class="section-intro">OpenForge is not a Git server. It is the community layer around your project: discovery, profiles, collaboration and project context.</p><div class="feature-list"><div class="feature-item"><span class="feature-check">✓</span><div><strong>Your repository stays where it is</strong><p>Git clone, push, pull and source files remain on GitHub or Codeberg.</p></div></div><div class="feature-item"><span class="feature-check">✓</span><div><strong>No code archive storage here</strong><p>OpenForge stores project information and community records, not repository bundles or source archives.</p></div></div><div class="feature-item"><span class="feature-check">✓</span><div><strong>Built for lightweight shared hosting</strong><p>Traditional PHP pages and MySQL, with no containers, background workers or webhook dependency.</p></div></div></div></div><div class="model-card"><div class="model-row"><span class="model-icon">⌂</span><div><strong>OpenForge · <?= e(parse_url((string)app_config('app_url','https://openforge.site.je'), PHP_URL_HOST) ?: 'openforge.site.je') ?></strong><small>Profiles · project pages · issues · stars</small></div></div><div class="model-row"><span class="model-icon">⑂</span><div><strong>GitHub or Codeberg</strong><small>Repository files · branches · commits · clone / push</small></div></div><div class="model-row"><span class="model-icon">◎</span><div><strong>Community contributors</strong><small>Discover · discuss · collaborate</small></div></div></div></div></section>
<section class="section" id="about" style="padding-top:0"><div class="container"><div class="panel flex-between" style="padding:28px;gap:20px;flex-wrap:wrap"><div><span class="section-kicker">Start building</span><h2 style="margin-top:5px">Make your work easier to find.</h2><p class="muted mb-0">Create your OpenForge profile and introduce a project to the community.</p></div><a class="button button-dark" href="<?= current_user()?'create-project.php':'register.php' ?>"><?= current_user()?'List a project':'Join OpenForge' ?> ↗</a></div></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
