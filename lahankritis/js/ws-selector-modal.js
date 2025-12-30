// WS Selector Modal Manager
(function() {
    'use strict';
    
    // Configuration for each WS
    const WS_CONFIG = {
        'bengawan-solo': {
            name: 'WS Bengawan Solo',
            file: 'bengawan-solo.html',
            region: 'Jawa Tengah & Jawa Timur',
            icon: '🏞️',
            badge: 'Data Lengkap ✓',
            badgeClass: 'ws-badge'
        },
        'brantas': {
            name: 'WS Brantas',
            file: 'brantas.html',
            region: 'Jawa Timur',
            icon: '🌊',
            badge: 'Tersedia',
            badgeClass: 'ws-badge'
        },
        'djratun': {
            name: 'WS Djratun Seluna',
            file: 'djratun.html',
            region: 'Jawa Tengah',
            icon: '💧',
            badge: 'Tersedia',
            badgeClass: 'ws-badge'
        },
        'serayu': {
            name: 'WS Serayu Bogowonto',
            file: 'serayu.html',
            region: 'Jawa Tengah',
            icon: '🏔️',
            badge: 'Tersedia',
            badgeClass: 'ws-badge'
        },
        'toba': {
            name: 'WS Toba Asahan',
            file: 'toba.html',
            region: 'Sumatera Utara',
            icon: '⛰️',
            badge: 'Tersedia',
            badgeClass: 'ws-badge'
        }
    };
    
    // Get current WS from filename
    function getCurrentWS() {
        const path = window.location.pathname;
        const filename = path.substring(path.lastIndexOf('/') + 1);
        
        for (let key in WS_CONFIG) {
            if (WS_CONFIG[key].file === filename) {
                return key;
            }
        }
        return 'bengawan-solo'; // default
    }
    
    // Create modal HTML
    function createModal() {
        const currentWS = getCurrentWS();
        
        let cardsHTML = '';
        for (let key in WS_CONFIG) {
            const ws = WS_CONFIG[key];
            const isActive = key === currentWS ? 'active' : '';
            const badgeClass = key === currentWS ? 'ws-badge active-badge' : ws.badgeClass;
            const badgeText = key === currentWS ? '✓ Aktif' : ws.badge;
            
            cardsHTML += `
                <div class="ws-card ${isActive}" onclick="WSSelector.selectWS('${key}')">
                    <span class="ws-icon">${ws.icon}</span>
                    <h3>${ws.name}</h3>
                    <p>${ws.region}</p>
                    <span class="${badgeClass}">${badgeText}</span>
                </div>
            `;
        }
        
        const modalHTML = `
            <!-- WS Selector Modal -->
            <div id="wsModal" class="ws-modal">
                <div class="ws-modal-content">
                    <div class="ws-modal-header">
                        <button class="ws-modal-close" onclick="WSSelector.closeModal()">&times;</button>
                        <h2>🌊 Pilih Wilayah Sungai</h2>
                        <p>Pindah ke Wilayah Sungai lain dengan satu klik</p>
                    </div>
                    <div class="ws-modal-body">
                        <div class="ws-grid">
                            ${cardsHTML}
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Loading Overlay -->
            <div id="wsLoading" class="ws-loading">
                <div class="ws-loading-content">
                    <div class="ws-spinner"></div>
                    <h4>Memuat Wilayah Sungai...</h4>
                    <p>Mohon tunggu sebentar</p>
                </div>
            </div>
        `;
        
        document.body.insertAdjacentHTML('beforeend', modalHTML);
    }
    
    // Create button
    function createButton() {
        const currentWS = getCurrentWS();
        const wsName = WS_CONFIG[currentWS] ? WS_CONFIG[currentWS].name : 'WS';
        
        const buttonHTML = `
            <button class="ws-selector-btn" onclick="WSSelector.openModal()">
                <i>🗺️</i> ${wsName}
            </button>
        `;
        
        document.body.insertAdjacentHTML('afterbegin', buttonHTML);
    }
    
    // Public API
    window.WSSelector = {
        init: function() {
            // Wait for DOM to be ready
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', function() {
                    createButton();
                    createModal();
                });
            } else {
                createButton();
                createModal();
            }
        },
        
        openModal: function() {
            const modal = document.getElementById('wsModal');
            if (modal) {
                modal.classList.add('show');
            }
        },
        
        closeModal: function() {
            const modal = document.getElementById('wsModal');
            if (modal) {
                modal.classList.remove('show');
            }
        },
        
        selectWS: function(wsKey) {
            const currentWS = getCurrentWS();
            
            // If selecting the same WS, just close modal
            if (wsKey === currentWS) {
                this.closeModal();
                return;
            }
            
            const ws = WS_CONFIG[wsKey];
            if (!ws) {
                console.error('Unknown WS:', wsKey);
                return;
            }
            
            // Show loading
            const loading = document.getElementById('wsLoading');
            if (loading) {
                loading.classList.add('show');
            }
            
            // Close modal
            this.closeModal();
            
            // Redirect after short delay
            setTimeout(function() {
                window.location.href = ws.file;
            }, 500);
        }
    };
    
    // Close modal when clicking outside
    document.addEventListener('click', function(e) {
        const modal = document.getElementById('wsModal');
        if (modal && e.target === modal) {
            WSSelector.closeModal();
        }
    });
    
    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            WSSelector.closeModal();
        }
    });
    
    // Auto-initialize
    WSSelector.init();
})();
