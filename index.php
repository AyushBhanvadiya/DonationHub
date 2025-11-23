<?php include 'partials/header.php'; ?>
<?php include 'partials/navbar.php'; ?>

<style>
@keyframes float {
  0%, 100% { transform: translateY(0px); }
  50% { transform: translateY(-20px); }
}

@keyframes slideInLeft {
  from { transform: translateX(-100px); opacity: 0; }
  to { transform: translateX(0); opacity: 1; }
}

@keyframes slideInRight {
  from { transform: translateX(100px); opacity: 0; }
  to { transform: translateX(0); opacity: 1; }
}

@keyframes fadeInUp {
  from { transform: translateY(30px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}

@keyframes pulse {
  0%, 100% { transform: scale(1); }
  50% { transform: scale(1.05); }
}

@keyframes slideInUp {
  from { transform: translateY(50px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}

@keyframes bounce {
  0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
  40% { transform: translateY(-10px); }
  60% { transform: translateY(-5px); }
}

@keyframes shimmer {
  0% { transform: translateX(-100%); }
  100% { transform: translateX(100%); }
}

@keyframes rotate {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

.hero-content {
  animation: slideInLeft 1s ease-out;
}

.hero-visual {
  animation: slideInRight 1s ease-out;
}

.floating-card:hover {
  animation: pulse 0.6s ease-in-out;
}

.btn-hero-primary:hover {
  transform: translateY(-3px);
  box-shadow: 0 20px 40px rgba(255, 107, 107, 0.6);
}

.btn-hero-secondary:hover {
  background: rgba(255,255,255,0.1);
  border-color: rgba(255,255,255,0.5);
  transform: translateY(-3px);
}

.donor-card1:hover {
  transform: translateY(-10px);
  box-shadow: 0 35px 70px rgba(0,0,0,0.15);
}

.donor-card2:hover {
  transform: translateY(-10px);
  box-shadow: 0 35px 70px rgba(0,0,0,0.15);
}

.donor-card3:hover {
  transform: translateY(-10px);
  box-shadow: 0 35px 70px rgba(0,0,0,0.15);
}

.impact-item:hover {
  transform: translateY(-10px);
  box-shadow: 0 35px 70px rgba(0,0,0,0.2);
}

.feature-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 35px 70px rgba(0,0,0,0.2);
}

.process-step:hover {
  transform: translateY(-10px);
  box-shadow: 0 30px 60px rgba(0,0,0,0.15);
}

.process-step:hover .process-number {
  animation: bounce 0.6s ease-in-out;
}

.shimmer-effect {
  position: relative;
  overflow: hidden;
}

.shimmer-effect::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
  animation: shimmer 2s infinite;
}

@media (max-width: 768px) {
  .hero-modern .container {
    grid-template-columns: 1fr;
    gap: 40px;
  }
  
  .hero-content h1 {
    font-size: 2.5rem !important;
  }
  
  .hero-actions {
    flex-direction: column;
    align-items: stretch;
  }
  
  .hero-stats {
    justify-content: center;
  }
}
</style>

<body class="home" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; margin: 0; padding: 0; overflow-x: hidden;">

<!-- Animated Background Elements -->
<div class="bg-animation" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1; overflow: hidden;">
  <div class="floating-shapes" style="position: absolute; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%; animation: float 6s ease-in-out infinite;"></div>
  <div class="floating-shapes" style="position: absolute; width: 150px; height: 150px; background: rgba(255,255,255,0.05); border-radius: 50%; animation: float 8s ease-in-out infinite reverse; top: 20%; right: 10%;"></div>
  <div class="floating-shapes" style="position: absolute; width: 80px; height: 80px; background: rgba(255,255,255,0.08); border-radius: 50%; animation: float 10s ease-in-out infinite; bottom: 20%; left: 15%;"></div>
</div>

<header class="hero-modern" style="position: relative; z-index: 1; padding: 100px 0; min-height: 100vh; display: flex; align-items: center;">
  <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px; display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;">
    <div class="hero-content" style="color: white;">
      <div class="hero-badge" style="background: rgba(255,255,255,0.2); backdrop-filter: blur(10px); padding: 12px 24px; border-radius: 50px; display: inline-block; margin-bottom: 30px; border: 1px solid rgba(255,255,255,0.3);">
        <span style="font-size: 0.9rem; font-weight: 600;">🌟 Trusted by 10,000+ Donors</span>
      </div>
      
      <h1 style="font-size: 4rem; font-weight: 800; margin: 0 0 30px 0; line-height: 1.1; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); background: linear-gradient(45deg, #fff, #f0f9ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
        Make a Difference with Every Donation
      </h1>
      
      <p style="font-size: 1.3rem; line-height: 1.6; margin-bottom: 40px; color: rgba(255,255,255,0.9); max-width: 500px;">
        Join thousands of compassionate individuals making a real impact. Donate money, books, or clothes to verified NGOs and community organizations. Your generosity creates lasting change.
      </p>
      
      <div class="hero-actions" style="display: flex; gap: 20px; flex-wrap: wrap; align-items: center;">
        <a href="donate.php" class="btn-hero-primary" style="background: linear-gradient(135deg, #ff6b6b, #ee5a24); color: white; padding: 18px 36px; border-radius: 50px; text-decoration: none; font-weight: 700; font-size: 1.1rem; box-shadow: 0 15px 35px rgba(255, 107, 107, 0.4); transition: all 0.3s ease; display: inline-block; position: relative; overflow: hidden;">
          <span style="position: relative; z-index: 2;">💝 Start Donating</span>
          <div style="position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent); transition: left 0.5s ease;"></div>
        </a>
        
        <a href="#impact" class="btn-hero-secondary" style="background: transparent; color: white; padding: 18px 36px; border: 2px solid rgba(255,255,255,0.3); border-radius: 50px; text-decoration: none; font-weight: 600; font-size: 1.1rem; backdrop-filter: blur(10px); transition: all 0.3s ease; display: inline-block;">
          📊 See Our Impact
        </a>
      </div>
      
      <div class="hero-stats" style="display: flex; gap: 40px; margin-top: 50px; flex-wrap: wrap;">
        <div class="stat-item" style="text-align: center;">
          <div style="font-size: 2.5rem; font-weight: 800; color: #ffd700; margin-bottom: 5px;">₹2.5M+</div>
          <div style="font-size: 0.9rem; color: rgba(255,255,255,0.8);">Raised</div>
        </div>
        <div class="stat-item" style="text-align: center;">
          <div style="font-size: 2.5rem; font-weight: 800; color: #ffd700; margin-bottom: 5px;">15K+</div>
          <div style="font-size: 0.9rem; color: rgba(255,255,255,0.8);">Lives Changed</div>
        </div>
        <div class="stat-item" style="text-align: center;">
          <div style="font-size: 2.5rem; font-weight: 800; color: #ffd700; margin-bottom: 5px;">500+</div>
          <div style="font-size: 0.9rem; color: rgba(255,255,255,0.8);">NGOs Supported</div>
        </div>
      </div>
    </div>
    
    <div class="hero-visual" style="position: relative;">
      <div class="hero-image-container" style="position: relative; width: 100%; height: 600px; border-radius: 30px; overflow: hidden; box-shadow: 0 30px 60px rgba(0,0,0,0.3);">
        <img src="../donation-system-with-admin-webhook/images/donation.png" alt="Donation Impact" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;">
        <div class="image-overlay" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(45deg, rgba(102, 126, 234, 0.8), rgba(118, 75, 162, 0.8)); display: flex; align-items: center; justify-content: center;">
          <div style="text-align: center; color: white;">
            <div style="font-size: 3rem; margin-bottom: 20px;">🤝</div>
            <h3 style="font-size: 1.5rem; margin: 0; font-weight: 700;">Together We Can</h3>
            <p style="font-size: 1rem; margin: 10px 0 0 0; opacity: 0.9;">Create Lasting Change</p>
          </div>
        </div>
      </div>
      
      <!-- Floating Cards -->
      <div class="floating-card" style="position: absolute; top: -20px; right: -20px; background: white; padding: 20px; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); animation: float 3s ease-in-out infinite;">
        <div style="display: flex; align-items: center; gap: 15px;">
          <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #4f46e5, #7c3aed); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem;">📚</div>
          <div>
            <div style="font-weight: 700; color: #333; font-size: 1.1rem;">Books Donated</div>
            <div style="color: #666; font-size: 0.9rem;">2,500+ Books</div>
          </div>
        </div>
      </div>
      
      <div class="floating-card" style="position: absolute; bottom: -20px; left: -20px; background: white; padding: 20px; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); animation: float 3s ease-in-out infinite reverse;">
        <div style="display: flex; align-items: center; gap: 15px;">
          <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #10b981, #059669); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem;">👕</div>
          <div>
            <div style="font-weight: 700; color: #333; font-size: 1.1rem;">Clothes Donated</div>
            <div style="color: #666; font-size: 0.9rem;">5,000+ Items</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>

<!-- Global Donation Statistics Section -->
<section class="stats-section" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 60px 0; margin: 40px 0;">
  <div class="container">
    <h2 style="text-align: center; color: white; margin-bottom: 40px; font-size: 2.5rem;">Global Impact of Donations</h2>
    <div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; text-align: center;">
      <div class="stat-item" style="background: rgba(255,255,255,0.1); padding: 30px; border-radius: 15px; backdrop-filter: blur(10px);">
        <h3 style="color: #ffd700; font-size: 3rem; margin: 0;">$485B</h3>
        <p style="color: white; font-size: 1.2rem; margin: 10px 0 0 0;">Global Charitable Giving (2023)</p>
      </div>
      <div class="stat-item" style="background: rgba(255,255,255,0.1); padding: 30px; border-radius: 15px; backdrop-filter: blur(10px);">
        <h3 style="color: #ffd700; font-size: 3rem; margin: 0;">1.8B</h3>
        <p style="color: white; font-size: 1.2rem; margin: 10px 0 0 0;">People Helped Worldwide</p>
      </div>
      <div class="stat-item" style="background: rgba(255,255,255,0.1); padding: 30px; border-radius: 15px; backdrop-filter: blur(10px);">
        <h3 style="color: #ffd700; font-size: 3rem; margin: 0;">67%</h3>
        <p style="color: white; font-size: 1.2rem; margin: 10px 0 0 0;">Of Donations Go to Individuals</p>
      </div>
      <div class="stat-item" style="background: rgba(255,255,255,0.1); padding: 30px; border-radius: 15px; backdrop-filter: blur(10px);">
        <h3 style="color: #ffd700; font-size: 3rem; margin: 0;">33%</h3>
        <p style="color: white; font-size: 1.2rem; margin: 10px 0 0 0;">Go to Organizations</p>
      </div>
    </div>
  </div>
</section>

<!-- Who Donates More Section -->
<section class="donor-stats" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); padding: 100px 0; margin: 0; position: relative; overflow: hidden;">
  <!-- Animated Background Elements -->
  <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at 20% 50%, rgba(79, 70, 229, 0.1) 0%, transparent 50%), radial-gradient(circle at 80% 20%, rgba(118, 75, 162, 0.1) 0%, transparent 50%), radial-gradient(circle at 40% 80%, rgba(236, 72, 153, 0.1) 0%, transparent 50%); pointer-events: none;"></div>
  
  <div class="container" style="position: relative; z-index: 1;">
    <div class="section-header" style="text-align: center; margin-bottom: 80px; animation: fadeInUp 1s ease-out;">
      <div style="background: linear-gradient(135deg, #4f46e5, #7c3aed); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-size: 1rem; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 20px;">DONOR INSIGHTS</div>
      <h2 style="color: #1e293b; font-size: 3.5rem; font-weight: 800; margin: 0 0 20px 0; text-shadow: 2px 2px 4px rgba(0,0,0,0.1);">Who Donates More?</h2>
      <p style="color: #64748b; font-size: 1.3rem; max-width: 600px; margin: 0 auto; line-height: 1.6;">Understanding the diverse landscape of charitable giving and the incredible impact of every contribution</p>
    </div>
    
    <div class="donor-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px;">
      <div class="donor-card" style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 15px 30px rgba(0,0,0,0.1); text-align: center; position: relative; overflow: hidden; transition: all 0.4s ease; border: 1px solid rgba(79, 70, 229, 0.1); animation: slideInUp 1s ease-out;">
        <div style="position: absolute; top: 0; left: 0; right: 0; height: 5px; background: linear-gradient(90deg, #4f46e5, #7c3aed, #ec4899);"></div>
        <div style="position: relative; z-index: 1;">
          <div style="width: 120px; height: 120px; border-radius: 50%; background: linear-gradient(135deg, #4f46e5, #7c3aed); margin: 0 auto 30px; display: flex; align-items: center; justify-content: center; box-shadow: 0 20px 40px rgba(79, 70, 229, 0.3); animation: pulse 2s ease-in-out infinite;">
            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=80&h=80&fit=crop&crop=face" alt="Individual Donors" style="width: 80px; height: 80px; border-radius: 50%; border: 4px solid white;">
          </div>
          <div style="background: linear-gradient(135deg, #4f46e5, #7c3aed); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-size: 2.5rem; font-weight: 800; margin-bottom: 15px;">72%</div>
          <h3 style="color: #1e293b; margin-bottom: 20px; font-size: 1.8rem; font-weight: 700;">Individual Donors</h3>
          <p style="font-size: 1.1rem; color: #64748b; line-height: 1.7; margin-bottom: 25px;">The heart of charitable giving comes from compassionate individuals like you. Your personal contribution creates the most meaningful and direct impact in communities worldwide.</p>
          <div style="background: #f1f5f9; padding: 15px; border-radius: 15px; border-left: 4px solid #4f46e5;">
            <div style="font-size: 0.9rem; color: #64748b; font-weight: 600;">💝 Every individual donation matters</div>
          </div>
        </div>
      </div>
      
      <div class="donor-card" style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 15px 30px rgba(0,0,0,0.1); text-align: center; position: relative; overflow: hidden; transition: all 0.4s ease; border: 1px solid rgba(16, 185, 129, 0.1); animation: slideInUp 1s ease-out 0.2s both;">
        <div style="position: absolute; top: 0; left: 0; right: 0; height: 5px; background: linear-gradient(90deg, #10b981, #059669, #047857);"></div>
        <div style="position: relative; z-index: 1;">
          <div style="width: 120px; height: 120px; border-radius: 50%; background: linear-gradient(135deg, #10b981, #059669); margin: 0 auto 30px; display: flex; align-items: center; justify-content: center; box-shadow: 0 20px 40px rgba(16, 185, 129, 0.3); animation: pulse 2s ease-in-out infinite 0.5s;">
            <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=80&h=80&fit=crop&crop=face" alt="Corporate Donors" style="width: 80px; height: 80px; border-radius: 50%; border: 4px solid white;">
          </div>
          <div style="background: linear-gradient(135deg, #10b981, #059669); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-size: 2.5rem; font-weight: 800; margin-bottom: 15px;">18%</div>
          <h3 style="color: #1e293b; margin-bottom: 20px; font-size: 1.8rem; font-weight: 700;">Corporate Donors</h3>
          <p style="font-size: 1.1rem; color: #64748b; line-height: 1.7; margin-bottom: 25px;">Businesses and foundations play a crucial role in supporting large-scale initiatives, providing resources for community development and sustainable impact programs.</p>
          <div style="background: #f0fdf4; padding: 15px; border-radius: 15px; border-left: 4px solid #10b981;">
            <div style="font-size: 0.9rem; color: #64748b; font-weight: 600;">🏢 Strategic corporate partnerships</div>
          </div>
        </div>
      </div>
      
      <div class="donor-card" style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 15px 30px rgba(0,0,0,0.1); text-align: center; position: relative; overflow: hidden; transition: all 0.4s ease; border: 1px solid rgba(168, 85, 247, 0.1); animation: slideInUp 1s ease-out 0.4s both;">
        <div style="position: absolute; top: 0; left: 0; right: 0; height: 5px; background: linear-gradient(90deg, #a855f7, #9333ea, #7c3aed);"></div>
        <div style="position: relative; z-index: 1;">
          <div style="width: 120px; height: 120px; border-radius: 50%; background: linear-gradient(135deg, #a855f7, #9333ea); margin: 0 auto 30px; display: flex; align-items: center; justify-content: center; box-shadow: 0 20px 40px rgba(168, 85, 247, 0.3); animation: pulse 2s ease-in-out infinite 1s;">
            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=80&h=80&fit=crop&crop=face" alt="Bequests" style="width: 80px; height: 80px; border-radius: 50%; border: 4px solid white;">
          </div>
          <div style="background: linear-gradient(135deg, #a855f7, #9333ea); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-size: 2.5rem; font-weight: 800; margin-bottom: 15px;">10%</div>
          <h3 style="color: #1e293b; margin-bottom: 20px; font-size: 1.8rem; font-weight: 700;">Bequests & Estates</h3>
          <p style="font-size: 1.1rem; color: #64748b; line-height: 1.7; margin-bottom: 25px;">Legacy giving ensures your impact continues for generations to come, creating lasting change that transcends lifetimes and builds a better future.</p>
          <div style="background: #faf5ff; padding: 15px; border-radius: 15px; border-left: 4px solid #a855f7;">
            <div style="font-size: 0.9rem; color: #64748b; font-weight: 600;">🌱 Lasting legacy impact</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Our Impact Section -->
<section id="impact" class="impact-section" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 120px 0; margin: 0; position: relative; overflow: hidden;">
  <!-- Animated Background -->
  <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at 30% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%), radial-gradient(circle at 70% 80%, rgba(255, 255, 255, 0.05) 0%, transparent 50%), radial-gradient(circle at 50% 50%, rgba(255, 255, 255, 0.08) 0%, transparent 50%); pointer-events: none;"></div>
  
  <div class="container" style="position: relative; z-index: 1;">
    <div class="section-header" style="text-align: center; margin-bottom: 80px; animation: fadeInUp 1s ease-out;">
      <div style="background: rgba(255,255,255,0.2); backdrop-filter: blur(10px); padding: 12px 24px; border-radius: 50px; display: inline-block; margin-bottom: 30px; border: 1px solid rgba(255,255,255,0.3);">
        <span style="color: white; font-size: 0.9rem; font-weight: 600; text-transform: uppercase; letter-spacing: 2px;">OUR IMPACT</span>
      </div>
      <h2 style="color: white; font-size: 3.5rem; font-weight: 800; margin: 0 0 20px 0; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">Making Real Change Happen</h2>
      <p style="color: rgba(255,255,255,0.9); font-size: 1.3rem; max-width: 700px; margin: 0 auto; line-height: 1.6;">Every donation creates a ripple effect of positive change. Here's how we're transforming lives and communities together.</p>
    </div>
    
    <div class="impact-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px;">
      <div class="impact-item" style="text-align: center; background: rgba(255,255,255,0.95); padding: 25px 20px; border-radius: 20px; backdrop-filter: blur(20px); box-shadow: 0 15px 30px rgba(0,0,0,0.2); transition: all 0.4s ease; border: 1px solid rgba(255,255,255,0.3); animation: slideInUp 1s ease-out;">
        <div style="width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, #4f46e5, #7c3aed); margin: 0 auto 25px; display: flex; align-items: center; justify-content: center; box-shadow: 0 15px 30px rgba(79, 70, 229, 0.3); animation: pulse 2s ease-in-out infinite;">
          <div style="font-size: 2.5rem;">📚</div>
        </div>
        <h3 style="color: #1e293b; margin-bottom: 15px; font-size: 1.6rem; font-weight: 700;">Education Support</h3>
        <p style="color: #64748b; font-size: 1.1rem; line-height: 1.6; margin-bottom: 20px;">Providing books and educational materials to underprivileged children, helping them access quality education and build a brighter future.</p>
        <div style="background: #f1f5f9; padding: 12px 20px; border-radius: 20px; display: inline-block;">
          <span style="color: #4f46e5; font-weight: 600; font-size: 0.9rem;">2,500+ Books Donated</span>
        </div>
      </div>
      
      <div class="impact-item" style="text-align: center; background: rgba(255,255,255,0.95); padding: 25px 20px; border-radius: 20px; backdrop-filter: blur(20px); box-shadow: 0 15px 30px rgba(0,0,0,0.2); transition: all 0.4s ease; border: 1px solid rgba(255,255,255,0.3); animation: slideInUp 1s ease-out 0.2s both;">
        <div style="width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, #10b981, #059669); margin: 0 auto 25px; display: flex; align-items: center; justify-content: center; box-shadow: 0 15px 30px rgba(16, 185, 129, 0.3); animation: pulse 2s ease-in-out infinite 0.5s;">
          <div style="font-size: 2.5rem;">👕</div>
        </div>
        <h3 style="color: #1e293b; margin-bottom: 15px; font-size: 1.6rem; font-weight: 700;">Clothing Drive</h3>
        <p style="color: #64748b; font-size: 1.1rem; line-height: 1.6; margin-bottom: 20px;">Distributing warm clothes and essential garments to families in need, especially during harsh weather conditions.</p>
        <div style="background: #f0fdf4; padding: 12px 20px; border-radius: 20px; display: inline-block;">
          <span style="color: #10b981; font-weight: 600; font-size: 0.9rem;">5,000+ Items Distributed</span>
        </div>
      </div>
      
      <div class="impact-item" style="text-align: center; background: rgba(255,255,255,0.95); padding: 25px 20px; border-radius: 20px; backdrop-filter: blur(20px); box-shadow: 0 15px 30px rgba(0,0,0,0.2); transition: all 0.4s ease; border: 1px solid rgba(255,255,255,0.3); animation: slideInUp 1s ease-out 0.4s both;">
        <div style="width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, #f59e0b, #d97706); margin: 0 auto 25px; display: flex; align-items: center; justify-content: center; box-shadow: 0 15px 30px rgba(245, 158, 11, 0.3); animation: pulse 2s ease-in-out infinite 1s;">
          <div style="font-size: 2.5rem;">💰</div>
        </div>
        <h3 style="color: #1e293b; margin-bottom: 15px; font-size: 1.6rem; font-weight: 700;">Financial Aid</h3>
        <p style="color: #64748b; font-size: 1.1rem; line-height: 1.6; margin-bottom: 20px;">Direct monetary support to verified NGOs and community organizations working on ground-level social issues.</p>
        <div style="background: #fffbeb; padding: 12px 20px; border-radius: 20px; display: inline-block;">
          <span style="color: #f59e0b; font-weight: 600; font-size: 0.9rem;">₹2.5M+ Raised</span>
        </div>
      </div>
      
      <div class="impact-item" style="text-align: center; background: rgba(255,255,255,0.95); padding: 25px 20px; border-radius: 20px; backdrop-filter: blur(20px); box-shadow: 0 15px 30px rgba(0,0,0,0.2); transition: all 0.4s ease; border: 1px solid rgba(255,255,255,0.3); animation: slideInUp 1s ease-out 0.6s both;">
        <div style="width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, #ec4899, #be185d); margin: 0 auto 25px; display: flex; align-items: center; justify-content: center; box-shadow: 0 15px 30px rgba(236, 72, 153, 0.3); animation: pulse 2s ease-in-out infinite 1.5s;">
          <div style="font-size: 2.5rem;">🤝</div>
        </div>
        <h3 style="color: #1e293b; margin-bottom: 15px; font-size: 1.6rem; font-weight: 700;">Community Building</h3>
        <p style="color: #64748b; font-size: 1.1rem; line-height: 1.6; margin-bottom: 20px;">Connecting donors with verified organizations, creating a transparent and trustworthy donation ecosystem.</p>
        <div style="background: #fdf2f8; padding: 12px 20px; border-radius: 20px; display: inline-block;">
          <span style="color: #ec4899; font-weight: 600; font-size: 0.9rem;">500+ NGOs Connected</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- What We Do Section -->
<section class="what-we-do" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); padding: 120px 0; margin: 0; position: relative; overflow: hidden;">
  <!-- Background Pattern -->
  <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(45deg, rgba(79, 70, 229, 0.05) 25%, transparent 25%), linear-gradient(-45deg, rgba(79, 70, 229, 0.05) 25%, transparent 25%), linear-gradient(45deg, transparent 75%, rgba(79, 70, 229, 0.05) 75%), linear-gradient(-45deg, transparent 75%, rgba(79, 70, 229, 0.05) 75%); background-size: 60px 60px; background-position: 0 0, 0 30px, 30px -30px, -30px 0px;"></div>
  
  <div class="container" style="position: relative; z-index: 1;">
    <div class="section-header" style="text-align: center; margin-bottom: 80px; animation: fadeInUp 1s ease-out;">
      <div style="background: linear-gradient(135deg, #4f46e5, #7c3aed); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-size: 1rem; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 20px;">OUR PROCESS</div>
      <h2 style="color: #1e293b; font-size: 3.5rem; font-weight: 800; margin: 0 0 20px 0; text-shadow: 2px 2px 4px rgba(0,0,0,0.1);">How We Make It Work</h2>
      <p style="color: #64748b; font-size: 1.3rem; max-width: 600px; margin: 0 auto; line-height: 1.6;">A simple, transparent process that connects your generosity with those who need it most</p>
    </div>
    
    <div class="process-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; position: relative;">
      <!-- Connection Line -->
      <div style="position: absolute; top: 50px; left: 0; right: 0; height: 2px; background: linear-gradient(90deg, #4f46e5, #7c3aed, #ec4899, #f59e0b); opacity: 0.3; z-index: 0;"></div>
      
      <div class="process-step" style="text-align: center; padding: 25px 20px; background: white; border-radius: 20px; box-shadow: 0 15px 30px rgba(0,0,0,0.1); position: relative; z-index: 1; transition: all 0.4s ease; animation: slideInUp 1s ease-out;">
        <div style="background: linear-gradient(135deg, #4f46e5, #7c3aed); color: white; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: 800; margin: 0 auto 25px; box-shadow: 0 15px 30px rgba(79, 70, 229, 0.3); position: relative;">
          1
          <div style="position: absolute; top: -5px; right: -5px; width: 20px; height: 20px; background: #10b981; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.7rem;">✓</div>
        </div>
        <h3 style="color: #1e293b; margin-bottom: 20px; font-size: 1.6rem; font-weight: 700;">Connect Donors</h3>
        <p style="color: #64748b; line-height: 1.7; font-size: 1.1rem; margin-bottom: 20px;">We connect generous individuals and organizations with verified NGOs and community groups that need support.</p>
        <div style="background: #f1f5f9; padding: 15px; border-radius: 15px; border-left: 4px solid #4f46e5;">
          <div style="font-size: 0.9rem; color: #64748b; font-weight: 600;">🤝 Building meaningful connections</div>
        </div>
      </div>
      
      <div class="process-step" style="text-align: center; padding: 25px 20px; background: white; border-radius: 20px; box-shadow: 0 15px 30px rgba(0,0,0,0.1); position: relative; z-index: 1; transition: all 0.4s ease; animation: slideInUp 1s ease-out 0.2s both;">
        <div style="background: linear-gradient(135deg, #10b981, #059669); color: white; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: 800; margin: 0 auto 25px; box-shadow: 0 15px 30px rgba(16, 185, 129, 0.3); position: relative;">
          2
          <div style="position: absolute; top: -5px; right: -5px; width: 20px; height: 20px; background: #f59e0b; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.7rem;">✓</div>
        </div>
        <h3 style="color: #1e293b; margin-bottom: 20px; font-size: 1.6rem; font-weight: 700;">Verify Organizations</h3>
        <p style="color: #64748b; line-height: 1.7; font-size: 1.1rem; margin-bottom: 20px;">All partner organizations are thoroughly verified to ensure your donations reach legitimate causes and make real impact.</p>
        <div style="background: #f0fdf4; padding: 15px; border-radius: 15px; border-left: 4px solid #10b981;">
          <div style="font-size: 0.9rem; color: #64748b; font-weight: 600;">🔍 Rigorous verification process</div>
        </div>
      </div>
      
      <div class="process-step" style="text-align: center; padding: 25px 20px; background: white; border-radius: 20px; box-shadow: 0 15px 30px rgba(0,0,0,0.1); position: relative; z-index: 1; transition: all 0.4s ease; animation: slideInUp 1s ease-out 0.4s both;">
        <div style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: 800; margin: 0 auto 25px; box-shadow: 0 15px 30px rgba(245, 158, 11, 0.3); position: relative;">
          3
          <div style="position: absolute; top: -5px; right: -5px; width: 20px; height: 20px; background: #ec4899; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.7rem;">✓</div>
        </div>
        <h3 style="color: #1e293b; margin-bottom: 20px; font-size: 1.6rem; font-weight: 700;">Track Impact</h3>
        <p style="color: #64748b; line-height: 1.7; font-size: 1.1rem; margin-bottom: 20px;">We provide transparent tracking of how your donations are used and the impact they create in communities.</p>
        <div style="background: #fffbeb; padding: 15px; border-radius: 15px; border-left: 4px solid #f59e0b;">
          <div style="font-size: 0.9rem; color: #64748b; font-weight: 600;">📊 Real-time impact tracking</div>
        </div>
      </div>
      
      <div class="process-step" style="text-align: center; padding: 25px 20px; background: white; border-radius: 20px; box-shadow: 0 15px 30px rgba(0,0,0,0.1); position: relative; z-index: 1; transition: all 0.4s ease; animation: slideInUp 1s ease-out 0.6s both;">
        <div style="background: linear-gradient(135deg, #ec4899, #be185d); color: white; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: 800; margin: 0 auto 25px; box-shadow: 0 15px 30px rgba(236, 72, 153, 0.3); position: relative;">
          4
          <div style="position: absolute; top: -5px; right: -5px; width: 20px; height: 20px; background: #4f46e5; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.7rem;">✓</div>
        </div>
        <h3 style="color: #1e293b; margin-bottom: 20px; font-size: 1.6rem; font-weight: 700;">Generate Receipts</h3>
        <p style="color: #64748b; line-height: 1.7; font-size: 1.1rem; margin-bottom: 20px;">Every donation generates a proper receipt for tax purposes and personal records, ensuring transparency and accountability.</p>
        <div style="background: #fdf2f8; padding: 15px; border-radius: 15px; border-left: 4px solid #ec4899;">
          <div style="font-size: 0.9rem; color: #64748b; font-weight: 600;">📄 Instant receipt generation</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Features Section -->
<section class="features-modern" style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%); padding: 120px 0; margin: 0; position: relative; overflow: hidden;">
  <!-- Animated Background -->
  <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at 20% 30%, rgba(79, 70, 229, 0.1) 0%, transparent 50%), radial-gradient(circle at 80% 70%, rgba(16, 185, 129, 0.1) 0%, transparent 50%), radial-gradient(circle at 50% 50%, rgba(236, 72, 153, 0.1) 0%, transparent 50%); pointer-events: none;"></div>
  
  <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px; position: relative; z-index: 1;">
    <div class="section-header" style="text-align: center; margin-bottom: 80px; animation: fadeInUp 1s ease-out;">
      <div style="background: linear-gradient(135deg, #4f46e5, #7c3aed); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-size: 1rem; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 20px;">WHY CHOOSE US</div>
      <h2 style="color: white; font-size: 3.5rem; font-weight: 800; margin: 0 0 20px 0; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">Powerful Features</h2>
      <p style="color: rgba(255,255,255,0.9); font-size: 1.3rem; max-width: 600px; margin: 0 auto; line-height: 1.6;">Experience the most advanced donation platform with cutting-edge features designed for maximum impact and convenience</p>
    </div>
    
    <div class="features-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px;">
      <div class="feature-card" style="background: rgba(255,255,255,0.95); padding: 30px 25px; border-radius: 20px; box-shadow: 0 15px 30px rgba(0,0,0,0.2); text-align: center; position: relative; overflow: hidden; transition: all 0.4s ease; animation: slideInUp 1s ease-out;">
        <div style="position: absolute; top: 0; left: 0; right: 0; height: 5px; background: linear-gradient(90deg, #4f46e5, #7c3aed, #ec4899);"></div>
        <div style="position: relative; z-index: 1;">
          <div style="width: 100px; height: 100px; border-radius: 25px; background: linear-gradient(135deg, #4f46e5, #7c3aed); margin: 0 auto 30px; display: flex; align-items: center; justify-content: center; box-shadow: 0 20px 40px rgba(79, 70, 229, 0.3); animation: pulse 2s ease-in-out infinite;">
            <img src="../donation-system-with-admin-webhook/images/secure-payments.avif" alt="Secure payments" style="width: 60px; height: 60px; border-radius: 15px; object-fit: cover;">
          </div>
          <h3 style="color: #1e293b; margin-bottom: 20px; font-size: 1.8rem; font-weight: 700;">Secure Payments</h3>
          <p style="color: #64748b; line-height: 1.7; font-size: 1.1rem; margin-bottom: 25px;">Razorpay-powered checkout with QR and card options, plus instant receipts. Bank-level security ensures your transactions are always protected.</p>
          <div style="background: #f1f5f9; padding: 15px; border-radius: 15px; border-left: 4px solid #4f46e5; margin-bottom: 20px;">
            <div style="font-size: 0.9rem; color: #64748b; font-weight: 600;">🔒 Bank-level security & encryption</div>
          </div>
          <div style="display: flex; justify-content: center; gap: 10px; flex-wrap: wrap;">
            <span style="background: #4f46e5; color: white; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">QR Code</span>
            <span style="background: #7c3aed; color: white; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">Cards</span>
            <span style="background: #ec4899; color: white; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">UPI</span>
          </div>
        </div>
      </div>
      
      <div class="feature-card" style="background: rgba(255,255,255,0.95); padding: 30px 25px; border-radius: 20px; box-shadow: 0 15px 30px rgba(0,0,0,0.2); text-align: center; position: relative; overflow: hidden; transition: all 0.4s ease; animation: slideInUp 1s ease-out 0.2s both;">
        <div style="position: absolute; top: 0; left: 0; right: 0; height: 5px; background: linear-gradient(90deg, #10b981, #059669, #047857);"></div>
        <div style="position: relative; z-index: 1;">
          <div style="width: 100px; height: 100px; border-radius: 25px; background: linear-gradient(135deg, #10b981, #059669); margin: 0 auto 30px; display: flex; align-items: center; justify-content: center; box-shadow: 0 20px 40px rgba(16, 185, 129, 0.3); animation: pulse 2s ease-in-out infinite 0.5s;">
            <img src="../donation-system-with-admin-webhook/images/transeparent-impact.avif" alt="Transparency" style="width: 60px; height: 60px; border-radius: 15px; object-fit: cover;">
          </div>
          <h3 style="color: #1e293b; margin-bottom: 20px; font-size: 1.8rem; font-weight: 700;">Transparent Impact</h3>
          <p style="color: #64748b; line-height: 1.7; font-size: 1.1rem; margin-bottom: 25px;">Track how donations are used and which NGO/charity benefits. Complete transparency in every transaction with real-time impact reporting.</p>
          <div style="background: #f0fdf4; padding: 15px; border-radius: 15px; border-left: 4px solid #10b981; margin-bottom: 20px;">
            <div style="font-size: 0.9rem; color: #64748b; font-weight: 600;">📊 Real-time impact tracking</div>
          </div>
          <div style="display: flex; justify-content: center; gap: 10px; flex-wrap: wrap;">
            <span style="background: #10b981; color: white; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">Live Updates</span>
            <span style="background: #059669; color: white; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">Reports</span>
            <span style="background: #047857; color: white; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">Analytics</span>
          </div>
        </div>
      </div>
      
      <div class="feature-card" style="background: rgba(255,255,255,0.95); padding: 30px 25px; border-radius: 20px; box-shadow: 0 15px 30px rgba(0,0,0,0.2); text-align: center; position: relative; overflow: hidden; transition: all 0.4s ease; animation: slideInUp 1s ease-out 0.4s both;">
        <div style="position: absolute; top: 0; left: 0; right: 0; height: 5px; background: linear-gradient(90deg, #f59e0b, #d97706, #b45309);"></div>
        <div style="position: relative; z-index: 1;">
          <div style="width: 100px; height: 100px; border-radius: 25px; background: linear-gradient(135deg, #f59e0b, #d97706); margin: 0 auto 30px; display: flex; align-items: center; justify-content: center; box-shadow: 0 20px 40px rgba(245, 158, 11, 0.3); animation: pulse 2s ease-in-out infinite 1s;">
            <img src="../donation-system-with-admin-webhook/images/chatbot-support.avif" alt="Support" style="width: 60px; height: 60px; border-radius: 15px; object-fit: cover;">
          </div>
          <h3 style="color: #1e293b; margin-bottom: 20px; font-size: 1.8rem; font-weight: 700;">24/7 Chatbot Support</h3>
          <p style="color: #64748b; line-height: 1.7; font-size: 1.1rem; margin-bottom: 25px;">Get instant answers via our AI-powered chatbot. Available 24/7 to help with donations, tracking, and any questions you might have.</p>
          <div style="background: #fffbeb; padding: 15px; border-radius: 15px; border-left: 4px solid #f59e0b; margin-bottom: 20px;">
            <div style="font-size: 0.9rem; color: #64748b; font-weight: 600;">🤖 AI-powered instant responses</div>
          </div>
          <div style="display: flex; justify-content: center; gap: 10px; flex-wrap: wrap;">
            <span style="background: #f59e0b; color: white; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">24/7</span>
            <span style="background: #d97706; color: white; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">AI Powered</span>
            <span style="background: #b45309; color: white; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">Instant</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- <button id="chatbot-toggle">💬</button> -->

<script>
document.getElementById("chatbot-toggle").onclick = function(){
    let bot = document.getElementById("chatbot-box");
    bot.style.display = (bot.style.display === "none" || bot.style.display === "") ? "block" : "none";
};
</script>


<?php include 'partials/footer.php'; ?>
<script src="https://www.gstatic.com/dialogflow-console/fast/messenger/bootstrap.js?v=1"></script>
<df-messenger
  intent="WELCOME"
  chat-title="DonationChatbot"
  agent-id="f33ece61-44d1-4c98-a0ba-f2ece5c4a53b"
  language-code="en"
></df-messenger>

</body></html>
