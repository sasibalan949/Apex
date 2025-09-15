// Color recommendations functionality
class ColorRecommendations {
    constructor() {
        this.initEventListeners();
        this.loadPalette('warm'); // Default palette
    }
    
    initEventListeners() {
        // Palette tab switching
        const paletteTabs = document.querySelectorAll('.palette-tab');
        paletteTabs.forEach(tab => {
            tab.addEventListener('click', (e) => {
                const palette = e.target.dataset.palette;
                this.switchPalette(palette);
            });
        });
    }
    
    switchPalette(palette) {
        // Update active tab
        const tabs = document.querySelectorAll('.palette-tab');
        tabs.forEach(tab => tab.classList.remove('active'));
        
        const activeTab = document.querySelector(`[data-palette="${palette}"]`);
        if (activeTab) activeTab.classList.add('active');
        
        // Load palette colors
        this.loadPalette(palette);
    }
    
    loadPalette(palette) {
        const colorPalettes = {
            warm: [
                { name: 'Sunset Orange', code: '#F59E0B', rgb: 'rgb(245, 158, 11)' },
                { name: 'Coral Red', code: '#EF4444', rgb: 'rgb(239, 68, 68)' },
                { name: 'Golden Yellow', code: '#F97316', rgb: 'rgb(249, 115, 22)' },
                { name: 'Sage Green', code: '#84CC16', rgb: 'rgb(132, 204, 22)' }
            ],
            cool: [
                { name: 'Ocean Blue', code: '#3B82F6', rgb: 'rgb(59, 130, 246)' },
                { name: 'Royal Purple', code: '#8B5CF6', rgb: 'rgb(139, 92, 246)' },
                { name: 'Teal', code: '#06B6D4', rgb: 'rgb(6, 182, 212)' },
                { name: 'Emerald', code: '#10B981', rgb: 'rgb(16, 185, 129)' }
            ],
            neutral: [
                { name: 'Charcoal', code: '#374151', rgb: 'rgb(55, 65, 81)' },
                { name: 'Slate Gray', code: '#6B7280', rgb: 'rgb(107, 114, 128)' },
                { name: 'Midnight', code: '#1F2937', rgb: 'rgb(31, 41, 55)' },
                { name: 'Graphite', code: '#111827', rgb: 'rgb(17, 24, 39)' }
            ]
        };
        
        const colors = colorPalettes[palette] || colorPalettes.warm;
        const colorGrid = document.getElementById('color-grid');
        
        if (colorGrid) {
            colorGrid.innerHTML = colors.map((color, index) => `
                <div class="color-card" data-color="${color.code}">
                    <div class="color-preview" style="background-color: ${color.code}"></div>
                    <div class="color-info">
                        <h4 class="color-name">${color.name}</h4>
                        <p class="color-code">${color.code}</p>
                        <div class="color-actions">
                            <button class="btn btn-sm btn-outline" onclick="copyColor('${color.code}')">Copy</button>
                            <button class="btn btn-sm btn-primary" onclick="viewOutfits('${color.code}')">View Outfits</button>
                        </div>
                    </div>
                </div>
            `).join('');
        }
    }
}

// Global functions
function copyColor(colorCode) {
    navigator.clipboard.writeText(colorCode).then(() => {
        // Show temporary feedback
        const button = event.target;
        const originalText = button.textContent;
        button.textContent = 'Copied!';
        setTimeout(() => {
            button.textContent = originalText;
        }, 1500);
    }).catch(err => {
        console.error('Failed to copy color:', err);
    });
}

function viewOutfits(colorCode) {
    // Generate outfit suggestions based on color
    const outfitSuggestions = document.getElementById('outfit-suggestions');
    if (outfitSuggestions) {
        outfitSuggestions.scrollIntoView({ behavior: 'smooth' });
        
        // Highlight the selected color in outfit suggestions
        const outfitCards = outfitSuggestions.querySelectorAll('.outfit-card');
        outfitCards.forEach(card => {
            card.style.borderLeft = `4px solid ${colorCode}`;
        });
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new ColorRecommendations();
});