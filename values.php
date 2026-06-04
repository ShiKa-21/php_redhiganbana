<?php // VALUES PAGE

$values = [
  [
    'num' => '01',
    'title' => 'Respect for <span>Origins</span>',
    'icon' => '🌸',
    'text' => 'We honor the cultural and symbolic inspirations behind our designs, especially Japanese themes   Higanbana, the Red Spider Lily   and carry that legacy with integrity and reverence.',
  ],
  [
    'num' => '02',
    'title' => 'Culture & <span>Influence</span>',
    'icon' => '🔥',
    'text' => 'We draw inspiration from streetwear and modern youth culture to stay raw and relevant. Our clothes live where tradition meets the street.',
  ],
  [
    'num' => '03',
    'title' => '<span>Consistency</span>',
    'icon' => '⚡',
    'text' => 'We commit to quality, identity, and vision. No shortcuts. No compromises. Every piece we release carries the full weight of what Red Higan stands for.',
  ],
  [
    'num' => '04',
    'title' => 'Fearless <span>Expression</span>',
    'icon' => '🗡',
    'text' => 'We create to speak through style   with passion. Taking self-confidence through our clothes. Wear what you mean. Mean what you wear.',
  ],
  [
    'num' => '05',
    'title' => 'Inner <span>Reflection</span>',
    'icon' => '🪞',
    'text' => 'We strip away excess so that what remains carries true weight and intention. Simplicity isn\'t emptiness   it\'s precision.',
  ],
  [
    'num' => '06',
    'title' => 'Continuity of <span>Growth</span>',
    'icon' => '♾',
    'text' => 'We see life as a continuous cycle of breaking, rebuilding, and becoming. Like the Higanbana that blooms in autumn   beauty rises from endings.',
  ],
];
?>

<!-- Hero -->
<section class="values-hero">
  <div class="values-hero-bg"></div>
  <div class="values-hero-content">
    <div class="section-label reveal" style="justify-content:center">WHAT WE STAND FOR</div>
    <h1 class="section-title reveal reveal-delay-1" style="font-size:clamp(3rem,8vw,8rem); margin-bottom:1rem">
      CORE <span class="red">VALUES</span>
    </h1>
    <p class="section-text reveal reveal-delay-2" style="margin:0 auto; text-align:center">
      Six principles. One identity. Everything Red Higan does is grounded in these foundations.
    </p>
  </div>
</section>

<!-- Values Grid -->
<div class="values-grid">
  <?php foreach ($values as $i => $v): ?>
  <div class="value-card reveal reveal-delay-<?= ($i % 2) + 1 ?>">
    <div class="value-number"><?= $v['num'] ?></div>
    <span class="value-icon"><?= $v['icon'] ?></span>
    <div class="value-title"><?= $v['title'] ?></div>
    <p class="value-text"><?= htmlspecialchars($v['text']) ?></p>
  </div>
  <?php endforeach; ?>
</div>

<!-- Typography -->
<section class="typography-section">
  <div class="section-label reveal">IDENTITY</div>
  <h2 class="section-title reveal reveal-delay-1">OUR <span class="red">TYPOGRAPHY</span></h2>
  <p class="section-text reveal reveal-delay-2" style="margin-bottom:0">
    "Our typography combines a serif font for elegance and emotion, and a bold font for strength and streetwear identity. This contrast reflects the balance of our brand."
  </p>
  <div class="type-showcase">
    <div class="reveal">
      <div class="type-sample-label">DISPLAY FONT   POWER & STREET</div>
      <div class="type-sample-display">RED<br/>HIGAN</div>
      <div class="type-note">Bebas Neue · Bold, confident, unapologetic</div>
    </div>
    <div class="reveal reveal-delay-1">
      <div class="type-sample-label">BODY FONT   ELEGANCE & DEPTH</div>
      <div class="type-sample-serif" style="font-size:1.2rem; color:var(--white); margin-bottom:0.5rem">
        Not made to impress. Made to express.
      </div>
      <div class="type-sample-serif">
        Clothing born from the space between life and something more   where the Red Spider Lily blooms.
      </div>
      <div class="type-note">Noto Serif Ethiopic · Refined, emotive, intentional</div>
    </div>
  </div>
</section>

<!-- Closing statement -->
<section class="section" style="border-top:1px solid rgba(204,0,0,0.15)">
  <div class="statement-bg"></div>
  <div class="reveal" style="text-align:center; max-width:700px; margin:0 auto">
    <p class="statement-text" style="font-size:clamp(2rem,5vw,4.5rem)">
      "Wear what<br/>you <em>are.</em>"
    </p>
  </div>
</section>
