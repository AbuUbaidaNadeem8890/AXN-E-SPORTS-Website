// Bracket visualization and interaction
class BracketManager {
    constructor() {
        this.tournament = bracketData.tournament;
        this.matches = bracketData.matches;
        this.teams = bracketData.teams;
        this.matchesByRound = bracketData.matchesByRound;
        this.totalRounds = bracketData.totalRounds;
        this.siteUrl = bracketData.siteUrl;
        
        this.container = document.getElementById('bracket-container');
        this.sidebar = document.getElementById('match-sidebar');
        this.matchDetails = document.getElementById('match-details');
        this.matchModal = document.getElementById('match-modal');
        this.modalContent = document.getElementById('match-modal-content');
        
        this.zoomLevel = 1;
        this.liveUpdates = false;
        this.updateInterval = null;
        
        this.init();
    }
    
    init() {
        if (!this.tournament) {
            this.showNoTournament();
            return;
        }
        
        this.generateBracket();
        this.setupEventListeners();
        this.setupControls();
        
        // Auto-update if tournament is active
        if (this.tournament.status === 'in_progress') {
            this.enableLiveUpdates();
        }
    }
    
    generateBracket() {
        if (!this.container) return;
        
        this.container.innerHTML = '';
        
        // Create bracket structure
        const bracket = document.createElement('div');
        bracket.className = 'bracket';
        bracket.style.transform = `scale(${this.zoomLevel})`;
        
        // Generate rounds
        for (let roundNum = 1; roundNum <= this.totalRounds; roundNum++) {
            const round = this.createRound(roundNum);
            bracket.appendChild(round);
            
            // Add connector between rounds (except last round)
            if (roundNum < this.totalRounds) {
                const connector = this.createConnector();
                bracket.appendChild(connector);
            }
        }
        
        this.container.appendChild(bracket);
        
        // Generate matches for each round
        this.populateMatches();
    }
    
    createRound(roundNumber) {
        const round = document.createElement('div');
        round.className = 'bracket-round';
        round.dataset.round = roundNumber;
        
        const roundTitle = document.createElement('h3');
        roundTitle.className = 'bracket-round-title';
        
        // Determine round name based on tournament format
        let roundName = '';
        switch (roundNumber) {
            case this.totalRounds:
                roundName = 'Finals';
                break;
            case this.totalRounds - 1:
                roundName = 'Semifinals';
                break;
            case this.totalRounds - 2:
                roundName = 'Quarterfinals';
                break;
            default:
                roundName = `Round ${roundNumber}`;
        }
        
        roundTitle.textContent = roundName;
        round.appendChild(roundTitle);
        
        const matchesContainer = document.createElement('div');
        matchesContainer.className = 'round-matches';
        round.appendChild(matchesContainer);
        
        return round;
    }
    
    createConnector() {
        const connector = document.createElement('div');
        connector.className = 'bracket-connector';
        return connector;
    }
    
    populateMatches() {
        // Clear existing matches
        document.querySelectorAll('.round-matches').forEach(container => {
            container.innerHTML = '';
        });
        
        // Populate matches from data
        this.matches.forEach(match => {
            this.addMatchToBracket(match);
        });
        
        // Fill empty slots with TBD
        this.fillEmptySlots();
    }
    
    addMatchToBracket(match) {
        const roundContainer = document.querySelector(`.bracket-round[data-round="${match.round_number}"] .round-matches`);
        if (!roundContainer) return;
        
        const matchElement = this.createMatchElement(match);
        roundContainer.appendChild(matchElement);
    }
    
    createMatchElement(match) {
        const matchDiv = document.createElement('div');
        matchDiv.className = 'bracket-match';
        matchDiv.dataset.matchId = match.id;
        
        // Determine match status class
        let statusClass = '';
        switch (match.status) {
            case 'live':
                statusClass = 'match-live';
                break;
            case 'completed':
                statusClass = 'match-completed';
                break;
            case 'scheduled':
                statusClass = 'match-upcoming';
                break;
            default:
                statusClass = 'match-tbd';
        }
        matchDiv.classList.add(statusClass);
        
        // Team 1
        const team1Div = this.createTeamElement(match.team1_name, match.team1_tag, 
                                               match.team1_logo, match.score_team1, 
                                               match.winner_id === match.team1_id);
        
        // Team 2
        const team2Div = this.createTeamElement(match.team2_name, match.team2_tag,
                                               match.team2_logo, match.score_team2,
                                               match.winner_id === match.team2_id);
        
        // Match info
        const matchInfo = document.createElement('div');
        matchInfo.className = 'match-info';
        
        if (match.scheduled_time) {
            const time = new Date(match.scheduled_time).toLocaleTimeString([], {
                hour: '2-digit',
                minute: '2-digit'
            });
            matchInfo.innerHTML = `<span class="match-time">${time}</span>`;
        }
        
        if (match.selected_map) {
            matchInfo.innerHTML += `<span class="match-map">${match.selected_map}</span>`;
        }
        
        // Add click handler
        matchDiv.addEventListener('click', () => this.showMatchDetails(match.id));
        
        // Add elements to match div
        matchDiv.appendChild(team1Div);
        matchDiv.appendChild(team2Div);
        matchDiv.appendChild(matchInfo);
        
        return matchDiv;
    }
    
    createTeamElement(name, tag, logo, score, isWinner) {
        const teamDiv = document.createElement('div');
        teamDiv.className = 'bracket-team';
        
        if (isWinner) {
            teamDiv.classList.add('team-winner');
        }
        
        let teamContent = '';
        
        if (name) {
            teamContent = `
                <div class="team-logo-small">
                    ${logo ? 
                        `<img src="${this.siteUrl}assets/uploads/team-logos/${logo}" alt="${name}">` : 
                        `<i class="fas fa-users"></i>`}
                </div>
                <div class="team-name">
                    <span class="team-tag">[${tag}]</span>
                    <span class="team-fullname">${name}</span>
                </div>
            `;
            
            if (score !== null && score !== undefined) {
                teamContent += `<div class="team-score">${score}</div>`;
            }
        } else {
            teamContent = '<div class="team-tbd">TBD</div>';
        }
        
        teamDiv.innerHTML = teamContent;
        return teamDiv;
    }
    
    fillEmptySlots() {
        // Calculate total matches per round
        for (let roundNum = 1; roundNum <= this.totalRounds; roundNum++) {
            const roundContainer = document.querySelector(`.bracket-round[data-round="${roundNum}"] .round-matches`);
            if (!roundContainer) continue;
            
            const matchesInRound = Math.pow(2, this.totalRounds - roundNum);
            const currentMatches = roundContainer.children.length;
            
            // Add empty slots if needed
            for (let i = currentMatches; i < matchesInRound; i++) {
                const emptyMatch = this.createEmptyMatch(roundNum, i + 1);
                roundContainer.appendChild(emptyMatch);
            }
        }
    }
    
    createEmptyMatch(roundNumber, matchNumber) {
        const matchDiv = document.createElement('div');
        matchDiv.className = 'bracket-match match-empty';
        matchDiv.dataset.round = roundNumber;
        matchDiv.dataset.match = matchNumber;
        
        matchDiv.innerHTML = `
            <div class="bracket-team">
                <div class="team-tbd">TBD</div>
            </div>
            <div class="bracket-team">
                <div class="team-tbd">TBD</div>
            </div>
        `;
        
        return matchDiv;
    }
    
    showMatchDetails(matchId) {
        const match = this.matches.find(m => m.id == matchId);
        if (!match) return;
        
        // Update sidebar content
        this.matchDetails.innerHTML = this.generateMatchDetailsHTML(match);
        
        // Show sidebar
        this.sidebar.classList.add('active');
        
        // Also update modal (for mobile)
        this.modalContent.innerHTML = this.generateMatchDetailsHTML(match, true);
    }
    
    generateMatchDetailsHTML(match, forModal = false) {
        const scheduledTime = match.scheduled_time ? 
            new Date(match.scheduled_time).toLocaleString() : 'Not scheduled';
        
        const startedTime = match.started_at ? 
            new Date(match.started_at).toLocaleString() : 'Not started';
        
        const completedTime = match.completed_at ? 
            new Date(match.completed_at).toLocaleString() : 'Not completed';
        
        let mapPoolHTML = '';
        if (match.map_pool) {
            try {
                const maps = JSON.parse(match.map_pool);
                mapPoolHTML = maps.map(map => `<span class="map-tag">${map}</span>`).join('');
            } catch (e) {
                mapPoolHTML = match.map_pool;
            }
        }
        
        return `
            <div class="match-details-content">
                <div class="match-header">
                    <h4>Match ${match.match_number} - Round ${match.round_number}</h4>
                    <span class="match-status-badge status-${match.status}">
                        ${match.status.charAt(0).toUpperCase() + match.status.slice(1)}
                    </span>
                </div>
                
                <div class="teams-comparison">
                    <div class="team-detail ${match.winner_id == match.team1_id ? 'winner' : ''}">
                        <div class="team-header">
                            ${match.team1_logo ? 
                                `<img src="${this.siteUrl}assets/uploads/team-logos/${match.team1_logo}" alt="${match.team1_name}">` : 
                                `<i class="fas fa-users"></i>`}
                            <h5>${match.team1_name || 'TBD'} [${match.team1_tag || '???'}]</h5>
                        </div>
                        <div class="team-score-large">${match.score_team1 || 0}</div>
                        ${match.winner_id == match.team1_id ? 
                            '<div class="winner-indicator"><i class="fas fa-trophy"></i> Winner</div>' : ''}
                    </div>
                    
                    <div class="vs-separator">
                        <span>VS</span>
                    </div>
                    
                    <div class="team-detail ${match.winner_id == match.team2_id ? 'winner' : ''}">
                        <div class="team-header">
                            ${match.team2_logo ? 
                                `<img src="${this.siteUrl}assets/uploads/team-logos/${match.team2_logo}" alt="${match.team2_name}">` : 
                                `<i class="fas fa-users"></i>`}
                            <h5>${match.team2_name || 'TBD'} [${match.team2_tag || '???'}]</h5>
                        </div>
                        <div class="team-score-large">${match.score_team2 || 0}</div>
                        ${match.winner_id == match.team2_id ? 
                            '<div class="winner-indicator"><i class="fas fa-trophy"></i> Winner</div>' : ''}
                    </div>
                </div>
                
                <div class="match-info-details">
                    <div class="info-section">
                        <h6><i class="fas fa-clock"></i> Schedule</h6>
                        <p><strong>Scheduled:</strong> ${scheduledTime}</p>
                        <p><strong>Started:</strong> ${startedTime}</p>
                        <p><strong>Completed:</strong> ${completedTime}</p>
                    </div>
                    
                    <div class="info-section">
                        <h6><i class="fas fa-map"></i> Map Information</h6>
                        <p><strong>Selected Map:</strong> ${match.selected_map || 'Not selected'}</p>
                        ${mapPoolHTML ? `
                            <p><strong>Map Pool:</strong></p>
                            <div class="map-pool">${mapPoolHTML}</div>
                        ` : ''}
                    </div>
                    
                    ${match.vod_link ? `
                        <div class="info-section">
                            <h6><i class="fas fa-video"></i> Recording</h6>
                            <a href="${match.vod_link}" target="_blank" class="btn btn-small">
                                <i class="fas fa-play"></i> Watch VOD
                            </a>
                        </div>
                    ` : ''}
                    
                    ${match.notes ? `
                        <div class="info-section">
                            <h6><i class="fas fa-sticky-note"></i> Notes</h6>
                            <p>${match.notes}</p>
                        </div>
                    ` : ''}
                </div>
                
                ${forModal ? '' : `
                    <div class="match-actions">
                        <button class="btn btn-small btn-primary report-score-btn" data-match-id="${match.id}">
                            <i class="fas fa-flag"></i> Report Score
                        </button>
                        <button class="btn btn-small dispute-match-btn" data-match-id="${match.id}">
                            <i class="fas fa-exclamation-triangle"></i> Dispute
                        </button>
                    </div>
                `}
            </div>
        `;
    }
    
    setupEventListeners() {
        // Tournament selection
        const tournamentSelect = document.getElementById('tournament-select');
        if (tournamentSelect) {
            tournamentSelect.addEventListener('change', (e) => {
                if (e.target.value) {
                    window.location.href = `bracket.php?tournament=${e.target.value}`;
                }
            });
        }
        
        // Sidebar close
        const sidebarClose = this.sidebar?.querySelector('.sidebar-close');
        if (sidebarClose) {
            sidebarClose.addEventListener('click', () => {
                this.sidebar.classList.remove('active');
            });
        }
        
        // Modal close
        const modalClose = this.matchModal?.querySelector('.modal-close');
        if (modalClose) {
            modalClose.addEventListener('click', () => {
                this.matchModal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            });
        }
        
        // Close sidebar when clicking outside on mobile
        if (window.innerWidth <= 768) {
            document.addEventListener('click', (e) => {
                if (this.sidebar.classList.contains('active') && 
                    !this.sidebar.contains(e.target) && 
                    !e.target.closest('.bracket-match')) {
                    this.sidebar.classList.remove('active');
                }
            });
        }
        
        // View team buttons
        document.querySelectorAll('.view-team-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const teamId = e.target.dataset.teamId;
                this.showTeamDetails(teamId);
            });
        });
    }
    
    setupControls() {
        // Zoom controls
        document.getElementById('zoom-in')?.addEventListener('click', () => {
            this.zoomLevel = Math.min(this.zoomLevel + 0.1, 2);
            this.updateZoom();
        });
        
        document.getElementById('zoom-out')?.addEventListener('click', () => {
            this.zoomLevel = Math.max(this.zoomLevel - 0.1, 0.5);
            this.updateZoom();
        });
        
        document.getElementById('reset-view')?.addEventListener('click', () => {
            this.zoomLevel = 1;
            this.updateZoom();
            this.container.scrollTo({
                left: this.container.scrollWidth / 2 - this.container.clientWidth / 2,
                behavior: 'smooth'
            });
        });
        
        // Print button
        document.getElementById('print-bracket')?.addEventListener('click', () => {
            window.print();
        });
        
        // Share button
        document.getElementById('share-bracket')?.addEventListener('click', () => {
            this.shareBracket();
        });
        
        // Live updates toggle
        const liveUpdateBtn = document.getElementById('live-update');
        if (liveUpdateBtn) {
            liveUpdateBtn.addEventListener('click', () => {
                if (this.liveUpdates) {
                    this.disableLiveUpdates();
                    liveUpdateBtn.innerHTML = '<i class="fas fa-sync"></i> Enable Live Updates';
                    liveUpdateBtn.classList.remove('btn-success');
                    liveUpdateBtn.classList.add('btn-primary');
                } else {
                    this.enableLiveUpdates();
                    liveUpdateBtn.innerHTML = '<i class="fas fa-sync fa-spin"></i> Live Updates Enabled';
                    liveUpdateBtn.classList.remove('btn-primary');
                    liveUpdateBtn.classList.add('btn-success');
                }
            });
        }
    }
    
    updateZoom() {
        const bracket = this.container.querySelector('.bracket');
        if (bracket) {
            bracket.style.transform = `scale(${this.zoomLevel})`;
        }
    }
    
    async enableLiveUpdates() {
        this.liveUpdates = true;
        
        // Initial update
        await this.updateBracketData();
        
        // Set up interval for updates
        this.updateInterval = setInterval(async () => {
            await this.updateBracketData();
        }, 30000); // Update every 30 seconds
    }
    
    disableLiveUpdates() {
        this.liveUpdates = false;
        if (this.updateInterval) {
            clearInterval(this.updateInterval);
            this.updateInterval = null;
        }
    }
    
    async updateBracketData() {
        try {
            const response = await fetch(`api/tournaments.php?action=get_bracket&tournament_id=${this.tournament.id}`);
            const data = await response.json();
            
            if (data.success) {
                // Update matches
                this.matches = data.matches;
                this.matchesByRound = data.matchesByRound;
                
                // Re-populate bracket
                this.populateMatches();
                
                // Show update notification
                Toast.show('Bracket updated', 'info', 2000);
            }
        } catch (error) {
            console.error('Error updating bracket:', error);
        }
    }
    
    shareBracket() {
        const tournamentName = this.tournament.name;
        const tournamentId = this.tournament.id;
        const url = `${window.location.origin}${window.location.pathname}?tournament=${tournamentId}`;
        const text = `Check out the bracket for ${tournamentName} on AXN E-Sports!`;
        
        if (navigator.share) {
            navigator.share({
                title: tournamentName + ' Bracket',
                text: text,
                url: url
            });
        } else {
            // Fallback: copy to clipboard
            navigator.clipboard.writeText(`${text}\n${url}`)
                .then(() => {
                    Toast.show('Link copied to clipboard!', 'success', 3000);
                })
                .catch(() => {
                    Toast.show('Failed to copy link', 'error', 3000);
                });
        }
    }
    
    async showTeamDetails(teamId) {
        try {
            const response = await fetch(`api/teams.php?id=${teamId}`);
            const data = await response.json();
            
            if (data.success) {
                const team = data.team;
                this.modalContent.innerHTML = this.generateTeamDetailsHTML(team);
                this.matchModal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        } catch (error) {
            console.error('Error loading team details:', error);
            Toast.show('Failed to load team details', 'error', 3000);
        }
    }
    
    generateTeamDetailsHTML(team) {
        return `
            <div class="team-details">
                <div class="team-header-large">
                    <div class="team-logo-large">
                        ${team.logo ? 
                            `<img src="${this.siteUrl}assets/uploads/team-logos/${team.logo}" alt="${team.name}">` : 
                            `<i class="fas fa-users"></i>`}
                    </div>
                    <div class="team-info-large">
                        <h3>${team.name}</h3>
                        <p class="team-tag-large">[${team.tag}]</p>
                        <p class="team-region-large">${team.region.toUpperCase()}</p>
                        <p class="team-created">Created: ${new Date(team.created_at).toLocaleDateString()}</p>
                    </div>
                </div>
                
                ${team.description ? `
                    <div class="team-description">
                        <h4>Description</h4>
                        <p>${team.description}</p>
                    </div>
                ` : ''}
                
                <div class="team-stats">
                    <h4>Statistics</h4>
                    <div class="stats-grid">
                        <div class="stat-item">
                            <div class="stat-value">${team.total_wins || 0}</div>
                            <div class="stat-label">Wins</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value">${team.total_losses || 0}</div>
                            <div class="stat-label">Losses</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value">${team.win_rate || 0}%</div>
                            <div class="stat-label">Win Rate</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value">${team.points || 0}</div>
                            <div class="stat-label">Points</div>
                        </div>
                    </div>
                </div>
                
                <div class="team-actions">
                    <a href="team.php?id=${team.id}" class="btn btn-primary">
                        <i class="fas fa-external-link-alt"></i> View Full Profile
                    </a>
                </div>
            </div>
        `;
    }
    
    showNoTournament() {
        this.container.innerHTML = `
            <div class="empty-bracket">
                <i class="fas fa-bracket-curly"></i>
                <h3>No Tournament Selected</h3>
                <p>Select a tournament from the dropdown above to view its bracket.</p>
                <a href="tournaments.php" class="btn btn-primary">
                    <i class="fas fa-trophy"></i> Browse Tournaments
                </a>
            </div>
        `;
    }
}

// Initialize bracket when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.bracketManager = new BracketManager();
    
    // Make bracket manager available globally
    window.BracketManager = BracketManager;
});