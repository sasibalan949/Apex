// Design suggestions functionality
class DesignSuggestions {
    constructor() {
        this.initEventListeners();
        this.loadDesigns();
    }
    
    initEventListeners() {
        const patternFilter = document.getElementById('pattern-filter');
        const styleFilter = document.getElementById('style-filter');
        const occasionFilter = document.getElementById('occasion-filter');
        
        [patternFilter, styleFilter, occasionFilter].forEach(filter => {
            if (filter) {
                filter.addEventListener('change', () => this.filterDesigns());
            }
        });
    }
    
    loadDesigns() {
        // Design data would typically come from database
        this.designs = [
            {
                id: 1,
                name: 'Bohemian Floral',
                pattern: 'floral',
                style: 'bohemian',
                occasion: 'casual',
                description: 'Perfect for casual summer days',
                tags: ['Floral', 'Bohemian', 'Casual']
            },
            {
                id: 2,
                name: 'Modern Geometric',
                pattern: 'geometric',
                style: 'modern',
                occasion: 'business',
                description: 'Professional and contemporary',
                tags: ['Geometric', 'Modern', 'Business']
            },
            {
                id: 3,
                name: 'Minimalist Abstract',
                pattern: 'abstract',
                style: 'minimalist',
                occasion: 'formal',
                description: 'Elegant and sophisticated',
                tags: ['Abstract', 'Minimalist', 'Formal']
            },
            {
                id: 4,
                name: 'Classic Tribal',
                pattern: 'tribal',
                style: 'classic',
                occasion: 'party',
                description: 'Bold and eye-catching',
                tags: ['Tribal', 'Classic', 'Party']
            },
            {
                id: 5,
                name: 'Elegant Floral',
                pattern: 'floral',
                style: 'classic',
                occasion: 'formal',
                description: 'Timeless elegance',
                tags: ['Floral', 'Classic', 'Formal']
            },
            {
                id: 6,
                name: 'Urban Geometric',
                pattern: 'geometric',
                style: 'modern',
                occasion: 'casual',
                description: 'Contemporary city style',
                tags: ['Geometric', 'Modern', 'Casual']
            }
        ];
        
        this.renderDesigns(this.designs);
    }
    
    filterDesigns() {
        const patternFilter = document.getElementById('pattern-filter').value;
        const styleFilter = document.getElementById('style-filter').value;
        const occasionFilter = document.getElementById('occasion-filter').value;
        
        let filteredDesigns = this.designs.filter(design => {
            return (!patternFilter || design.pattern === patternFilter) &&
                   (!styleFilter || design.style === styleFilter) &&
                   (!occasionFilter || design.occasion === occasionFilter);
        });
        
        this.renderDesigns(filteredDesigns);
    }
    
    renderDesigns(designs) {
        const designGrid = document.getElementById('design-grid');
        if (!designGrid) return;
        
        if (designs.length === 0) {
            designGrid.innerHTML = '<div class="no-results">No designs found matching your criteria.</div>';
            return;
        }
        
        designGrid.innerHTML = designs.map(design => `
            <div class="design-card" data-pattern="${design.pattern}" data-style="${design.style}" data-occasion="${design.occasion}">
                <div class="design-image">
                    <div class="pattern-preview ${design.pattern}-pattern"></div>
                </div>
                <div class="design-info">
                    <h4>${design.name}</h4>
                    <p>${design.description}</p>
                    <div class="design-tags">
                        ${design.tags.map(tag => `<span class="tag">${tag}</span>`).join('')}
                    </div>
                    <div class="design-actions">
                        <button class="btn btn-sm btn-outline" onclick="viewDesignDetails(${design.id})">View Details</button>
                        <button class="btn btn-sm btn-primary" onclick="selectDesign(${design.id})">Select Design</button>
                    </div>
                </div>
            </div>
        `).join('');
    }
}

// Global functions
function viewDesignDetails(designId) {
    console.log('Viewing details for design:', designId);
    // In a real application, this would open a modal or navigate to a detail page
    alert(`Viewing details for design ${designId}`);
}

function selectDesign(designId) {
    console.log('Selected design:', designId);
    // In a real application, this would save the selection to user preferences
    const button = event.target;
    const originalText = button.textContent;
    button.textContent = 'Selected!';
    button.style.background = '#10B981';
    
    setTimeout(() => {
        button.textContent = originalText;
        button.style.background = '';
    }, 2000);
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new DesignSuggestions();
});