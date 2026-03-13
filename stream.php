<?php include 'includes/header.php'; ?>

<div class="stream-container">
    <h2><i class="fas fa-broadcast-tower"></i> Live Streaming Hub</h2>
    
    <!-- Main Stream Layout -->
    <div class="stream-layout">
        <!-- Video Player Section -->
        <div class="stream-main">
            <div class="video-player">
                <div class="video-placeholder">
                    <div class="play-button">
                        <i class="fas fa-play"></i>
                    </div>
                    <p style="margin-top: 20px; color: #a0a8b8; font-family: 'Rajdhani', sans-serif;">
                        Click to start watching
                    </p>
                </div>
                <div class="stream-status">
                    <span class="live-badge">LIVE</span>
                    <span class="viewer-count"><i class="fas fa-eye"></i> <span id="viewer-count">12,847</span> viewers</span>
                </div>
            </div>
            
            <!-- Stream Info -->
            <div class="stream-info">
                <h3 class="stream-title"><i class="fas fa-trophy" style="color: #39ff14;"></i> Tumpangan Championship Finals - Grand Final</h3>
                <div class="streamer-info">
                    <img src="assets/images/leader.jpg" alt="Streamer" class="streamer-avatar">
                    <div>
                        <p class="streamer-name">Tumpangan Official</p>
                        <p style="font-size: 0.9rem; color: #6b7280;">Professional Esports Channel</p>
                    </div>
                </div>
                <div class="stream-stats">
                    <div class="stat-item">
                        <i class="fas fa-clock"></i>
                        <span>Started 2h ago</span>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-thumbs-up" style="color: #ff004c;"></i>
                        <span>8.2K</span>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-share" style="color: #00d4ff;"></i>
                        <span>1.5K</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Live Chat Section -->
        <div class="chat-container">
            <div class="chat-header">
                <h3><i class="fas fa-comments"></i> Live Chat</h3>
                <span class="chat-count"><i class="fas fa-users"></i> 3,247</span>
            </div>
            <div class="chat-messages" id="chat-messages">
                <div class="chat-message">
                    <div class="chat-user" style="background: linear-gradient(135deg, #ff6b00, #ff004c);">P</div>
                    <div class="chat-content">
                        <span class="chat-username">ProGamer99</span>
                        <p class="chat-text">Let's gooo! 🔥</p>
                    </div>
                </div>
                <div class="chat-message">
                    <div class="chat-user" style="background: linear-gradient(135deg, #00d4ff, #39ff14);">M</div>
                    <div class="chat-content">
                        <span class="chat-username">MLBBChamp</span>
                        <p class="chat-text">Best tournament ever!</p>
                    </div>
                </div>
                <div class="chat-message">
                    <div class="chat-user" style="background: linear-gradient(135deg, #bf00ff, #00d4ff);">V</div>
                    <div class="chat-content">
                        <span class="chat-username">ValoRush</span>
                        <p class="chat-text">GGWP team! 💪</p>
                    </div>
                </div>
                <div class="chat-message">
                    <div class="chat-user" style="background: linear-gradient(135deg, #ff4655, #0f1923);">S</div>
                    <div class="chat-content">
                        <span class="chat-username">SniperWolf</span>
                        <p class="chat-text">Can't wait for the finals!</p>
                    </div>
                </div>
                <div class="chat-message">
                    <div class="chat-user" style="background: linear-gradient(135deg, #f7931e, #ffcc00);">C</div>
                    <div class="chat-content">
                        <span class="chat-username">CS_Legend</span>
                        <p class="chat-text">This is intense 🔥🔥🔥</p>
                    </div>
                </div>
                <div class="chat-message">
                    <div class="chat-user" style="background: linear-gradient(135deg, #39ff14, #00d4ff);">T</div>
                    <div class="chat-content">
                        <span class="chat-username">TheFinalsKing</span>
                        <p class="chat-text">Tumpangan fighting! 🇲🇾🇲🇾</p>
                    </div>
                </div>
            </div>
            <div class="chat-input-container">
                <input type="text" class="chat-input" placeholder="Send a message...">
                <button class="chat-send"><i class="fas fa-paper-plane"></i> Send</button>
            </div>
        </div>
    </div>
    
    <!-- Game Sections -->
    <div class="game-sections">
        <h2 style="margin-bottom: 30px;"><i class="fas fa-gamepad"></i> Game Streaming Channels</h2>
        
        <!-- Game Tabs -->
        <div class="game-tabs">
            <button class="game-tab active" onclick="filterGames('all')">
                <i class="fas fa-globe"></i> All Games
            </button>
            <button class="game-tab" onclick="filterGames('mlbb')">
                <i class="fab fa-android"></i> MLBB
            </button>
            <button class="game-tab" onclick="filterGames('csgo')">
                <i class="fas fa-crosshairs"></i> Counter Strike
            </button>
            <button class="game-tab" onclick="filterGames('thefinals')">
                <i class="fas fa-fist-raised"></i> The Finals
            </button>
            <button class="game-tab" onclick="filterGames('valorant')">
                <i class="fas fa-bullseye"></i> Valorant
            </button>
        </div>
        
        <!-- Game Cards -->
        <div class="game-grid">
            <!-- Mobile Legends -->
            <div class="game-card" data-game="mlbb">
                <div class="game-card-header">
                    <div class="game-icon mlbb">
                        <i class="fab fa-android"></i>
                    </div>
                    <div>
                        <h4 class="game-card-title">Mobile Legends: Bang Bang</h4>
                        <p class="game-card-subtitle">MLBB Pro League</p>
                    </div>
                </div>
                <div class="game-card-body">
                    <div class="stream-preview">
                        <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #1a1d28, #2a2d38); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-mobile-alt" style="font-size: 3rem; color: #ff6b00;"></i>
                        </div>
                        <div class="play-overlay">
                            <i class="fas fa-play" style="color: #fff;"></i>
                        </div>
                        <div style="position: absolute; top: 10px; left: 10px;">
                            <span class="live-badge" style="font-size: 0.7rem;">LIVE</span>
                        </div>
                    </div>
                    <div class="game-stats-row">
                        <span class="game-viewers"><i class="fas fa-eye"></i> <span>5,234</span> watching</span>
                        <button class="watch-btn">Watch Now</button>
                    </div>
                </div>
            </div>
            
            <!-- CS:GO -->
            <div class="game-card" data-game="csgo">
                <div class="game-card-header">
                    <div class="game-icon csgo">
                        <i class="fas fa-crosshairs"></i>
                    </div>
                    <div>
                        <h4 class="game-card-title">Counter-Strike 2</h4>
                        <p class="game-card-subtitle">Counter Strike Championship</p>
                    </div>
                </div>
                <div class="game-card-body">
                    <div class="stream-preview">
                        <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #1a1d28, #2a2d38); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-crosshairs" style="font-size: 3rem; color: #f7931e;"></i>
                        </div>
                        <div class="play-overlay">
                            <i class="fas fa-play" style="color: #fff;"></i>
                        </div>
                        <div style="position: absolute; top: 10px; left: 10px;">
                            <span class="live-badge" style="font-size: 0.7rem;">LIVE</span>
                        </div>
                    </div>
                    <div class="game-stats-row">
                        <span class="game-viewers"><i class="fas fa-eye"></i> <span>3,891</span> watching</span>
                        <button class="watch-btn">Watch Now</button>
                    </div>
                </div>
            </div>
            
            <!-- The Finals -->
            <div class="game-card" data-game="thefinals">
                <div class="game-card-header">
                    <div class="game-icon thefinals">
                        <i class="fas fa-fist-raised"></i>
                    </div>
                    <div>
                        <h4 class="game-card-title">The Finals</h4>
                        <p class="game-card-subtitle">World Championship</p>
                    </div>
                </div>
                <div class="game-card-body">
                    <div class="stream-preview">
                        <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #1a1d28, #2a2d38); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-fist-raised" style="font-size: 3rem; color: #ff0055;"></i>
                        </div>
                        <div class="play-overlay">
                            <i class="fas fa-play" style="color: #fff;"></i>
                        </div>
                        <div style="position: absolute; top: 10px; left: 10px;">
                            <span class="live-badge" style="font-size: 0.7rem;">LIVE</span>
                        </div>
                    </div>
                    <div class="game-stats-row">
                        <span class="game-viewers"><i class="fas fa-eye"></i> <span>2,156</span> watching</span>
                        <button class="watch-btn">Watch Now</button>
                    </div>
                </div>
            </div>
            
            <!-- Valorant -->
            <div class="game-card" data-game="valorant">
                <div class="game-card-header">
                    <div class="game-icon valorant">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <div>
                        <h4 class="game-card-title">Valorant</h4>
                        <p class="game-card-subtitle">VCT Masters</p>
                    </div>
                </div>
                <div class="game-card-body">
                    <div class="stream-preview">
                        <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #1a1d28, #2a2d38); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-bullseye" style="font-size: 3rem; color: #ff4655;"></i>
                        </div>
                        <div class="play-overlay">
                            <i class="fas fa-play" style="color: #fff;"></i>
                        </div>
                        <div style="position: absolute; top: 10px; left: 10px;">
                            <span class="live-badge" style="font-size: 0.7rem;">LIVE</span>
                        </div>
                    </div>
                    <div class="game-stats-row">
                        <span class="game-viewers"><i class="fas fa-eye"></i> <span>8,742</span> watching</span>
                        <button class="watch-btn">Watch Now</button>
                    </div>
                </div>
            </div>
            
            <!-- Additional MLBB Stream -->
            <div class="game-card" data-game="mlbb">
                <div class="game-card-header">
                    <div class="game-icon mlbb">
                        <i class="fab fa-android"></i>
                    </div>
                    <div>
                        <h4 class="game-card-title">MLBB: Women's League</h4>
                        <p class="game-card-subtitle">Female Division</p>
                    </div>
                </div>
                <div class="game-card-body">
                    <div class="stream-preview">
                        <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #1a1d28, #2a2d38); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-mobile-alt" style="font-size: 3rem; color: #ff6b00;"></i>
                        </div>
                        <div class="play-overlay">
                            <i class="fas fa-play" style="color: #fff;"></i>
                        </div>
                        <div style="position: absolute; top: 10px; left: 10px;">
                            <span class="live-badge" style="font-size: 0.7rem;">LIVE</span>
                        </div>
                    </div>
                    <div class="game-stats-row">
                        <span class="game-viewers"><i class="fas fa-eye"></i> <span>1,892</span> watching</span>
                        <button class="watch-btn">Watch Now</button>
                    </div>
                </div>
            </div>
            
            <!-- Additional CS:GO Stream -->
            <div class="game-card" data-game="csgo">
                <div class="game-card-header">
                    <div class="game-icon csgo">
                        <i class="fas fa-crosshairs"></i>
                    </div>
                    <div>
                        <h4 class="game-card-title">Counter Strike Amateur Cup</h4>
                        <p class="game-card-subtitle">Regional Qualifiers</p>
                    </div>
                </div>
                <div class="game-card-body">
                    <div class="stream-preview">
                        <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #1a1d28, #2a2d38); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-crosshairs" style="font-size: 3rem; color: #f7931e;"></i>
                        </div>
                        <div class="play-overlay">
                            <i class="fas fa-play" style="color: #fff;"></i>
                        </div>
                        <div style="position: absolute; top: 10px; left: 10px;">
                            <span class="live-badge" style="font-size: 0.7rem;">LIVE</span>
                        </div>
                    </div>
                    <div class="game-stats-row">
                        <span class="game-viewers"><i class="fas fa-eye"></i> <span>945</span> watching</span>
                        <button class="watch-btn">Watch Now</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Upcoming Streams -->
    <div style="margin-top: 50px;">
        <h2 style="margin-bottom: 30px;"><i class="fas fa-calendar-alt"></i> Upcoming Streams</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
            <div class="card">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #ff6b00, #ff004c); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <i class="fab fa-android" style="font-size: 1.5rem;"></i>
                    </div>
                    <div>
                        <h4 style="font-family: 'Rajdhani', sans-serif; font-size: 1.2rem;">MLBB Showmatch</h4>
                        <p style="font-size: 0.9rem; color: #6b7280;">Tomorrow, 8:00 PM</p>
                    </div>
                </div>
            </div>
            <div class="card">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #ff4655, #0f1923); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-bullseye" style="font-size: 1.5rem;"></i>
                    </div>
                    <div>
                        <h4 style="font-family: 'Rajdhani', sans-serif; font-size: 1.2rem;">Valorant Scrims</h4>
                        <p style="font-size: 0.9rem; color: #6b7280;">Tomorrow, 10:00 PM</p>
                    </div>
                </div>
            </div>
            <div class="card">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #f7931e, #ffcc00); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-crosshairs" style="font-size: 1.5rem;"></i>
                    </div>
                    <div>
                        <h4 style="font-family: 'Rajdhani', sans-serif; font-size: 1.2rem;">Counter Strike Tournament</h4>
                        <p style="font-size: 0.9rem; color: #6b7280;">Saturday, 6:00 PM</p>
                    </div>
                </div>
            </div>
            <div class="card">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #ff0055, #ff6b00); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-fist-raised" style="font-size: 1.5rem;"></i>
                    </div>
                    <div>
                        <h4 style="font-family: 'Rajdhani', sans-serif; font-size: 1.2rem;">The Finals Cup</h4>
                        <p style="font-size: 0.9rem; color: #6b7280;">Sunday, 4:00 PM</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Game Filtering -->
<script>
function filterGames(gameType) {
    const cards = document.querySelectorAll('.game-card');
    const tabs = document.querySelectorAll('.game-tab');
    
    // Update active tab
    tabs.forEach(tab => {
        tab.classList.remove('active');
        if (tab.textContent.toLowerCase().includes(gameType) || (gameType === 'all' && tab.textContent.includes('All'))) {
            tab.classList.add('active');
        }
    });
    
    // Filter cards
    cards.forEach(card => {
        if (gameType === 'all' || card.dataset.game === gameType) {
            card.style.display = 'block';
            card.style.animation = 'fadeIn 0.5s ease';
        } else {
            card.style.display = 'none';
        }
    });
}

// Add animation keyframes
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
`;
document.head.appendChild(style);

// Simulate viewer count updates
setInterval(() => {
    const viewerCount = document.getElementById('viewer-count');
    const currentCount = parseInt(viewerCount.textContent.replace(',', ''));
    const newCount = currentCount + Math.floor(Math.random() * 10) - 3;
    viewerCount.textContent = newCount.toLocaleString();
}, 3000);
</script>

<?php include 'includes/footer.php'; ?>

