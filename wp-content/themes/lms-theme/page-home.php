<?php
/*
Template Name: Homepage
*/
get_header();
?>

<!-- HERO -->
<section class="hero" id="hero">
  <div class="hero-grid" aria-hidden="true"></div>
  <div class="hero-glow-1" aria-hidden="true"></div>
  <div class="hero-glow-2" aria-hidden="true"></div>
  <div class="container">
    <div class="hero-content">
      <div class="hero-left">
        <div class="hero-badge">🤖 AI-Powered Learning Platform</div>
        <h1>Master Skills.<br><span>Earn Certificates.</span><br>Get Hired.</h1>
        <p class="hero-desc">
          Join 85,000+ learners across Georgia and the Caucasus. Expert-led courses in Tech, Business, and Design — with an AI tutor available 24/7.
        </p>
        <div class="hero-ctas">
          <a href="/courses/" class="btn btn-purple" style="font-size:1rem;padding:14px 32px;">Explore Courses</a>
          <a href="/register/" class="btn btn-dark" style="font-size:1rem;padding:14px 32px;">Start Free →</a>
        </div>
        <div class="hero-social-proof">
          <div class="hero-avatars">
            <span>GK</span><span>NM</span><span>AT</span><span>SK</span><span>+</span>
          </div>
          <p class="hero-proof-text"><strong>85,000+</strong> learners already enrolled</p>
        </div>
      </div>
      <div class="hero-visual">
        <div class="learning-path">
          <div class="path-title">📊 Your Learning Progress</div>
          <?php
          $paths = [
            ['Python Fundamentals', 78],
            ['Data Analysis', 45],
            ['Machine Learning', 12],
          ];
          foreach ($paths as $p) : ?>
            <div class="path-bar-wrap">
              <div class="path-bar" style="--w:<?php echo esc_attr($p[1]); ?>%"></div>
            </div>
            <div class="path-label">
              <span style="color:rgba(255,255,255,0.8)"><?php echo esc_html($p[0]); ?></span>
              <span><?php echo esc_html($p[1]); ?>%</span>
            </div>
          <?php endforeach; ?>
          <div class="path-steps">
            <div class="path-step done"><div class="path-step-icon">📚</div><div class="path-step-name">Enroll</div></div>
            <div class="path-step done"><div class="path-step-icon">🎓</div><div class="path-step-name">Learn</div></div>
            <div class="path-step"><div class="path-step-icon">📝</div><div class="path-step-name">Quiz</div></div>
            <div class="path-step"><div class="path-step-icon">🏆</div><div class="path-step-name">Certificate</div></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- COURSES -->
<section class="courses-section section-pad" id="courses">
  <div class="container">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:2rem;flex-wrap:wrap;gap:1rem;">
      <div>
        <span class="section-label">Featured Courses</span>
        <h2>Start Learning Today</h2>
      </div>
      <a href="/courses/" class="section-link">All Courses →</a>
    </div>
    <div class="courses-grid">
      <?php
      $courses = [
        ['Python for Data Science', 'DM', 'Dr. Mamuka Dvalishvili', 'Beginner', '4.9', '(2,341)', '$49', '#1E1040'],
        ['UI/UX Design Mastery', 'NK', 'Nino Kvaratskhelia', 'Intermediate', '4.8', '(1,876)', '$39', '#0D3060'],
        ['Business English', 'ST', 'Sarah Thompson', 'All Levels', '4.9', '(3,102)', 'Free', '#1A2E10'],
        ['Digital Marketing', 'GJ', 'Giorgi Jikia', 'Beginner', '4.7', '(1,245)', '$29', '#2E1A10'],
        ['Web Development', 'AT', 'Aleksandre Tushurashvili', 'Beginner', '4.8', '(2,890)', '$59', '#0D2E30'],
        ['Financial Modeling', 'MK', 'Marina Khoshtaria', 'Advanced', '4.9', '(987)', '$79', '#1A1040'],
      ];
      foreach ($courses as $c) : ?>
        <div class="course-card reveal">
          <div class="course-img">
            <div class="course-img-bg" style="background:linear-gradient(135deg,<?php echo esc_attr($c[7]); ?>,<?php echo esc_attr($c[7]); ?>88);width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:2.5rem;opacity:0.6;">🎓</div>
            <span class="course-level"><?php echo esc_html($c[3]); ?></span>
          </div>
          <div class="course-body">
            <div class="course-instructor">
              <div class="instructor-avatar"><?php echo esc_html($c[1]); ?></div>
              <span class="instructor-name"><?php echo esc_html($c[2]); ?></span>
            </div>
            <div class="course-title"><?php echo esc_html($c[0]); ?></div>
            <div class="course-stars">★★★★★ <span class="course-rating-text"><?php echo esc_html($c[4]); ?> <?php echo esc_html($c[5]); ?></span></div>
            <div class="course-footer">
              <div class="course-price"><?php echo esc_html($c[6]); ?></div>
              <button class="btn-enroll">Enroll Now</button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- AI TUTOR -->
<section class="ai-section section-pad" id="ai-tutor">
  <div class="container">
    <div class="ai-inner">
      <div class="ai-content">
        <div class="ai-label">✨ New Feature</div>
        <h2>Meet Your AI Tutor</h2>
        <p>Get instant answers, personalized explanations, and adaptive quizzes — powered by the latest AI technology.</p>
        <div class="ai-features">
          <div class="ai-feature">
            <div class="ai-feature-icon">🧠</div>
            <div class="ai-feature-text">
              <h4>Adaptive Learning</h4>
              <p>The AI adjusts difficulty based on your performance in real time.</p>
            </div>
          </div>
          <div class="ai-feature">
            <div class="ai-feature-icon">💬</div>
            <div class="ai-feature-text">
              <h4>24/7 Q&amp;A Support</h4>
              <p>Ask anything in Georgian, English, or Russian and get instant answers.</p>
            </div>
          </div>
          <div class="ai-feature">
            <div class="ai-feature-icon">📈</div>
            <div class="ai-feature-text">
              <h4>Progress Insights</h4>
              <p>Detailed analytics on your strengths and areas to improve.</p>
            </div>
          </div>
        </div>
      </div>
      <div class="chat-preview">
        <div class="chat-msg">
          <div class="chat-avatar student">You</div>
          <div class="chat-bubble">Can you explain what a Python list comprehension is?</div>
        </div>
        <div class="chat-msg user">
          <div class="chat-avatar ai">AI</div>
          <div class="chat-bubble">Sure! A list comprehension creates a new list from an existing one in one line. Example: <code>[x*2 for x in range(5)]</code> gives <code>[0, 2, 4, 6, 8]</code>.</div>
        </div>
        <div class="chat-msg">
          <div class="chat-avatar student">You</div>
          <div class="chat-bubble">Can you give me a quiz question on this?</div>
        </div>
        <div class="chat-msg user">
          <div class="chat-avatar ai">AI</div>
          <div class="chat-bubble">Of course! What does <code>[x**2 for x in [1,2,3]]</code> return? A) [2,4,6] B) [1,4,9] C) [1,2,3]</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- INSTRUCTORS -->
<section class="instructors-section section-pad" id="instructors">
  <div class="container">
    <div class="section-header" style="text-align:center;margin-bottom:2.5rem;">
      <span class="section-label">Expert Faculty</span>
      <h2>Learn From the Best</h2>
    </div>
    <div class="instructors-grid">
      <?php
      $instructors = [
        ['DM', 'Dr. Mamuka Dvalishvili', 'Data Science & AI', ['Python', 'ML', 'TensorFlow'], '12 courses'],
        ['NK', 'Nino Kvaratskhelia', 'Design & Creative', ['Figma', 'UI/UX', 'Brand'], '8 courses'],
        ['GJ', 'Giorgi Jikia', 'Marketing & Growth', ['SEO', 'Analytics', 'Ads'], '6 courses'],
      ];
      foreach ($instructors as $i) : ?>
        <div class="instructor-card reveal">
          <div class="instr-avatar"><?php echo esc_html($i[0]); ?></div>
          <div class="instr-name"><?php echo esc_html($i[1]); ?></div>
          <div class="instr-expertise"><?php echo esc_html($i[2]); ?></div>
          <div class="instr-tags">
            <?php foreach ($i[3] as $tag) : ?>
              <span class="instr-tag"><?php echo esc_html($tag); ?></span>
            <?php endforeach; ?>
          </div>
          <div class="instr-courses"><?php echo esc_html($i[4]); ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CERTIFICATION -->
<section class="cert-section" id="certification">
  <div class="container">
    <div class="cert-inner">
      <div class="cert-badge">
        <div class="cert-icon">🏆</div>
        <h3>EduPro Certificate</h3>
        <p>Recognized by 200+ Georgian and international employers</p>
        <div class="cert-seal">
          <span class="cert-seal-item">ISO Accredited</span>
          <span class="cert-seal-item">Employer Verified</span>
          <span class="cert-seal-item">Digital + Print</span>
        </div>
      </div>
      <div class="cert-content">
        <span class="section-label" style="color:rgba(255,255,255,0.5);">Career Advancement</span>
        <h2 style="color:var(--color-white);">Get Certified.<br>Get Hired.</h2>
        <p>Our certificates are recognized by leading employers across Georgia, UAE, EU, and the US. Build your career with credentials that matter.</p>
        <div class="cert-steps">
          <div class="cert-step">
            <div class="cert-step-num">1</div>
            <div class="cert-step-text">Enroll in a course or learning path</div>
          </div>
          <div class="cert-step">
            <div class="cert-step-num">2</div>
            <div class="cert-step-text">Complete all modules and pass the final assessment</div>
          </div>
          <div class="cert-step">
            <div class="cert-step-num">3</div>
            <div class="cert-step-text">Receive your verified digital certificate instantly</div>
          </div>
          <div class="cert-step">
            <div class="cert-step-num">4</div>
            <div class="cert-step-text">Share on LinkedIn and with potential employers</div>
          </div>
        </div>
        <a href="/courses/" class="btn btn-purple" style="font-size:1rem;padding:14px 32px;">Get Certified Now</a>
      </div>
    </div>
  </div>
</section>

<!-- PRICING -->
<section class="pricing-section section-pad" id="pricing">
  <div class="container">
    <div class="section-header" style="text-align:center;margin-bottom:3rem;">
      <span class="section-label">Simple Pricing</span>
      <h2>Choose Your Plan</h2>
      <p style="max-width:400px;margin:0 auto;">Start free, upgrade when you're ready. Cancel anytime.</p>
    </div>
    <div class="pricing-grid">
      <div class="pricing-card">
        <div class="pricing-plan">Free</div>
        <div class="pricing-price">$0<span>/month</span></div>
        <p class="pricing-desc">Perfect for exploring the platform</p>
        <div class="pricing-features">
          <div class="pricing-feature">5 free courses access</div>
          <div class="pricing-feature">Community forum access</div>
          <div class="pricing-feature">Basic AI tutor (10 queries/day)</div>
          <div class="pricing-feature">Course completion badges</div>
        </div>
        <a href="/register/" class="btn btn-outline" style="width:100%;justify-content:center;">Get Started Free</a>
      </div>
      <div class="pricing-card featured">
        <div class="pricing-badge">Most Popular</div>
        <div class="pricing-plan">Pro</div>
        <div class="pricing-price">$19<span>/month</span></div>
        <p class="pricing-desc">For serious learners and career changers</p>
        <div class="pricing-features">
          <div class="pricing-feature">All 200+ courses unlimited</div>
          <div class="pricing-feature">Unlimited AI tutor access</div>
          <div class="pricing-feature">Official certificates</div>
          <div class="pricing-feature">Priority support</div>
          <div class="pricing-feature">Download for offline study</div>
        </div>
        <a href="/register/?plan=pro" class="btn btn-purple" style="width:100%;justify-content:center;">Start Pro Trial</a>
      </div>
      <div class="pricing-card">
        <div class="pricing-plan">Team</div>
        <div class="pricing-price">$49<span>/seat/mo</span></div>
        <p class="pricing-desc">For companies investing in team growth</p>
        <div class="pricing-features">
          <div class="pricing-feature">Everything in Pro</div>
          <div class="pricing-feature">Admin dashboard</div>
          <div class="pricing-feature">Custom learning paths</div>
          <div class="pricing-feature">Team progress analytics</div>
          <div class="pricing-feature">Dedicated account manager</div>
        </div>
        <a href="/contact/?plan=team" class="btn btn-dark" style="width:100%;justify-content:center;">Contact Sales</a>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
