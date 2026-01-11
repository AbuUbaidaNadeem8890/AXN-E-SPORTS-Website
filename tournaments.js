// Tournaments specific JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Initialize countdowns for featured tournaments
    initializeTournamentCountdowns();
    
    // Load more tournaments functionality
    const loadMoreBtn = document.getElementById('load-more-tournaments');
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', loadMoreTournaments);
    }
    
    // Create tournament form handling
    const createForm = document.getElementById('create-tournament-form');
    if (createForm) {
        createForm.addEventListener('submit', handleCreateTournament);
    }
    
    // Tournament registration handling
    document.querySelectorAll('.tournament-card .register-btn').forEach(btn => {
        btn.addEventListener('click', handleQuickRegister);
    });
});

function initializeTournamentCountdowns() {
    const countdownElements = document.querySelectorAll('.countdown[data-deadline]');
    
    countdownElements.forEach(element => {
        const deadline = new Date(element.dataset.deadline).getTime();
        
        function updateCountdown() {
            const now = new Date().getTime();
            const timeRemaining = deadline - now;
            
            if (timeRemaining < 0) {
                element.innerHTML = '<span class="expired">Registration Closed</span>';
                return;
            }
            
            const days = Math.floor(timeRemaining / (1000 * 60 * 60 * 24));
            const hours = Math.floor((timeRemaining % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((timeRemaining % (1000 * 60 * 60)) / (1000 * 60));
            
            const daysEl = element.querySelector('.days');
            const hoursEl = element.querySelector('.hours');
            const minutesEl = element.querySelector('.minutes');
            
            if (daysEl) daysEl.textContent = days.toString().padStart(2, '0');
            if (hoursEl) hoursEl.textContent = hours.toString().padStart(2, '0');
            if (minutesEl) minutesEl.textContent = minutes.toString().padStart(2, '0');
        }
        
        updateCountdown();
        setInterval(updateCountdown, 60000); // Update every minute
    });
}

async function loadMoreTournaments() {
    const btn = document.getElementById('load-more-tournaments');
    const container = document.getElementById('tournaments-container');
    const currentPage = parseInt(btn.dataset.page);
    const nextPage = currentPage + 1;
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
    
    try {
        const response = await fetch(`api/tournaments.php?page=${nextPage}&status=<?php echo $status; ?>`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        if (!response.ok) throw new Error('Failed to load tournaments');
        
        const data = await response.json();
        
        if (data.success && data.tournaments && data.tournaments.length > 0) {
            // Append new tournaments to container
            data.tournaments.forEach(tournament => {
                const card = createTournamentCard(tournament);
                container.appendChild(card);
            });
            
            btn.dataset.page = nextPage;
            
            // Hide button if no more tournaments
            if (!data.hasMore) {
                btn.style.display = 'none';
            }
            
            Toast.show('Loaded more tournaments', 'success', 2000);
        } else {
            Toast.show('No more tournaments to load', 'info', 3000);
            btn.style.display = 'none';
        }
    } catch (error) {
        console.error('Error loading tournaments:', error);
        Toast.show('Failed to load more tournaments', 'error', 3000);
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-plus"></i> Load More Tournaments';
    }
}

function createTournamentCard(tournament) {
    const card = document.createElement('div');
    card.className = 'tournament-card';
    card.dataset.id = tournament.id;
    
    const statusClass = `status-${tournament.status}`;
    const formattedDate = new Date(tournament.start_date).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric'
    });
    
    const formattedTime = new Date(tournament.start_date).toLocaleTimeString('en-US', {
        hour: 'numeric',
        minute: '2-digit'
    });
    
    card.innerHTML = `
        <div class="tournament-card-header" 
             style="background: linear-gradient(135deg, var(--color-secondary), var(--color-primary))">
            <div class="tournament-status-badge ${statusClass}">
                ${tournament.status.replace('_', ' ')}
            </div>
            ${tournament.is_featured ? '<div class="tournament-featured-badge"><i class="fas fa-star"></i> Featured</div>' : ''}
        </div>
        
        <div class="tournament-card-body">
            <h3 class="tournament-title">${tournament.name}</h3>
            <p class="tournament-game">
                <i class="fas fa-gamepad"></i> ${tournament.game}
            </p>
            
            <div class="tournament-meta">
                <div class="meta-item">
                    <i class="fas fa-calendar"></i>
                    <span>${formattedDate}</span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-clock"></i>
                    <span>${formattedTime} EST</span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-users"></i>
                    <span>${tournament.type}</span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-globe"></i>
                    <span>${tournament.region.toUpperCase()}</span>
                </div>
            </div>
            
            <div class="tournament-prize">
                <i class="fas fa-trophy"></i>
                <span class="prize-amount">$${tournament.prize_pool.toLocaleString()}</span>
                ${tournament.entry_fee > 0 ? 
                    `<span class="entry-fee">Entry: $${tournament.entry_fee.toFixed(2)}</span>` : 
                    '<span class="entry-fee free">Free Entry</span>'}
            </div>
            
            <div class="tournament-progress">
                <div class="progress-label">
                    <span>Registration: </span>
                    <span class="teams-count">0/${tournament.max_teams} teams</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: 30%"></div>
                </div>
            </div>
        </div>
        
        <div class="tournament-card-footer">
            <a href="tournament.php?id=${tournament.id}" class="btn btn-small">
                <i class="fas fa-info-circle"></i> Details
            </a>
            
            ${tournament.status === 'registration_open' ? 
                `<a href="register.php?tournament=${tournament.id}" 
                   class="btn btn-small btn-primary register-btn">
                    <i class="fas fa-user-plus"></i> Register
                </a>` : 
                tournament.status === 'in_progress' ?
                `<a href="bracket.php?tournament=${tournament.id}" 
                   class="btn btn-small btn-warning">
                    <i class="fas fa-play-circle"></i> Watch Live
                </a>` :
                `<a href="tournament.php?id=${tournament.id}" 
                   class="btn btn-small btn-info">
                    <i class="fas fa-history"></i> Results
                </a>`}
        </div>
    `;
    
    // Add event listener to register button
    const registerBtn = card.querySelector('.register-btn');
    if (registerBtn) {
        registerBtn.addEventListener('click', handleQuickRegister);
    }
    
    return card;
}

async function handleCreateTournament(e) {
    e.preventDefault();
    
    const form = e.target;
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());
    
    try {
        const response = await fetch('api/tournaments.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': data.csrf_token
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            Toast.show('Tournament created successfully!', 'success', 3000);
            
            // Close modal
            const modal = document.getElementById('create-tournament-modal');
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
            
            // Reload page after delay
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            Toast.show(result.message || 'Failed to create tournament', 'error', 3000);
        }
    } catch (error) {
        console.error('Error creating tournament:', error);
        Toast.show('Network error. Please try again.', 'error', 3000);
    }
}

async function handleQuickRegister(e) {
    e.preventDefault();
    
    const btn = e.target.closest('.register-btn');
    const tournamentId = btn.closest('.tournament-card').dataset.id;
    
    // Check if user is logged in
    try {
        const response = await fetch('api/auth.php?check=1');
        const result = await response.json();
        
        if (!result.loggedIn) {
            Toast.show('Please login to register', 'warning', 3000);
            setTimeout(() => {
                window.location.href = `login.php?redirect=${encodeURIComponent(window.location.href)}`;
            }, 1000);
            return;
        }
        
        // Show team selection modal
        showTeamSelectionModal(tournamentId);
    } catch (error) {
        console.error('Error checking login status:', error);
    }
}

function showTeamSelectionModal(tournamentId) {
    // Create modal for team selection
    const modal = document.createElement('div');
    modal.className = 'modal';
    modal.innerHTML = `
        <div class="modal-content">
            <div class="modal-header">
                <h3>Select Team for Registration</h3>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <div class="teams-list" id="teams-selection-list">
                    <div class="loading-spinner"></div>
                </div>
                <div class="modal-actions">
                    <button class="btn btn-primary" id="register-team-btn" disabled>
                        <i class="fas fa-user-plus"></i> Register Selected Team
                    </button>
                    <a href="create-team.php?tournament=${tournamentId}" class="btn btn-secondary">
                        <i class="fas fa-plus"></i> Create New Team
                    </a>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Load user's teams
    loadUserTeamsForRegistration(tournamentId, modal);
    
    // Close modal handlers
    modal.querySelector('.modal-close').addEventListener('click', () => {
        modal.remove();
        document.body.style.overflow = 'auto';
    });
    
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.remove();
            document.body.style.overflow = 'auto';
        }
    });
    
    document.body.style.overflow = 'hidden';
}

async function loadUserTeamsForRegistration(tournamentId, modal) {
    const teamsList = modal.querySelector('#teams-selection-list');
    
    try {
        const response = await fetch(`api/teams.php?user=1`);
        const result = await response.json();
        
        if (result.success && result.teams.length > 0) {
            teamsList.innerHTML = '';
            
            result.teams.forEach(team => {
                const teamItem = document.createElement('div');
                teamItem.className = 'team-selection-item';
                teamItem.dataset.teamId = team.id;
                teamItem.innerHTML = `
                    <div class="team-info">
                        <div class="team-logo-small">
                            ${team.logo ? 
                                `<img src="assets/uploads/team-logos/${team.logo}" alt="${team.name}">` : 
                                `<i class="fas fa-users"></i>`}
                        </div>
                        <div>
                            <h4>${team.name} [${team.tag}]</h4>
                            <p>${team.members_count} members • ${team.region.toUpperCase()}</p>
                        </div>
                    </div>
                    <div class="team-select">
                        <input type="radio" name="selected-team" value="${team.id}" id="team-${team.id}">
                        <label for="team-${team.id}">Select</label>
                    </div>
                `;
                
                teamsList.appendChild(teamItem);
            });
            
            // Add team selection handler
            teamsList.querySelectorAll('input[name="selected-team"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    const registerBtn = modal.querySelector('#register-team-btn');
                    registerBtn.disabled = false;
                    registerBtn.dataset.teamId = this.value;
                });
            });
            
            // Register button handler
            modal.querySelector('#register-team-btn').addEventListener('click', async function() {
                const teamId = this.dataset.teamId;
                await registerTeamForTournament(tournamentId, teamId, modal);
            });
            
        } else {
            teamsList.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-users"></i>
                    <p>You don't have any teams yet.</p>
                    <a href="create-team.php?tournament=${tournamentId}" class="btn btn-primary">
                        Create Your First Team
                    </a>
                </div>
            `;
        }
    } catch (error) {
        console.error('Error loading teams:', error);
        teamsList.innerHTML = `
            <div class="error-state">
                <i class="fas fa-exclamation-triangle"></i>
                <p>Failed to load your teams. Please try again.</p>
            </div>
        `;
    }
}

async function registerTeamForTournament(tournamentId, teamId, modal) {
    const registerBtn = modal.querySelector('#register-team-btn');
    const originalText = registerBtn.innerHTML;
    
    registerBtn.disabled = true;
    registerBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Registering...';
    
    try {
        const response = await fetch('api/tournaments.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: 'register',
                tournament_id: tournamentId,
                team_id: teamId,
                csrf_token: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            Toast.show('Successfully registered for tournament!', 'success', 3000);
            
            // Close modal after delay
            setTimeout(() => {
                modal.remove();
                document.body.style.overflow = 'auto';
                
                // Reload page to update registration status
                window.location.reload();
            }, 1000);
        } else {
            Toast.show(result.message || 'Registration failed', 'error', 3000);
            registerBtn.disabled = false;
            registerBtn.innerHTML = originalText;
        }
    } catch (error) {
        console.error('Error registering for tournament:', error);
        Toast.show('Network error. Please try again.', 'error', 3000);
        registerBtn.disabled = false;
        registerBtn.innerHTML = originalText;
    }
}

// Tournament search functionality
function searchTournaments(query) {
    const cards = document.querySelectorAll('.tournament-card');
    let visibleCount = 0;
    
    cards.forEach(card => {
        const title = card.querySelector('.tournament-title').textContent.toLowerCase();
        const game = card.querySelector('.tournament-game').textContent.toLowerCase();
        const description = card.textContent.toLowerCase();
        
        if (title.includes(query) || game.includes(query) || description.includes(query)) {
            card.style.display = 'block';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });
    
    // Show no results message if needed
    const container = document.getElementById('tournaments-container');
    let noResults = container.querySelector('.no-results-message');
    
    if (visibleCount === 0 && !noResults) {
        noResults = document.createElement('div');
        noResults.className = 'empty-state no-results-message';
        noResults.innerHTML = `
            <i class="fas fa-search"></i>
            <h3>No tournaments found</h3>
            <p>No tournaments match your search criteria.</p>
        `;
        container.appendChild(noResults);
    } else if (visibleCount > 0 && noResults) {
        noResults.remove();
    }
}

// Export functions for use in other modules
window.TournamentManager = {
    searchTournaments,
    registerTeamForTournament,
    showTeamSelectionModal
};