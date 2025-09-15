// Camera functionality for face analysis
class FaceAnalysis {
    constructor() {
        this.video = document.getElementById('camera-feed');
        this.canvas = document.getElementById('analysis-overlay');
        this.ctx = this.canvas ? this.canvas.getContext('2d') : null;
        this.stream = null;
        this.isAnalyzing = false;
        
        this.initEventListeners();
    }
    
    initEventListeners() {
        const startBtn = document.getElementById('start-camera');
        const captureBtn = document.getElementById('capture-photo');
        const stopBtn = document.getElementById('stop-camera');
        
        if (startBtn) startBtn.addEventListener('click', () => this.startCamera());
        if (captureBtn) captureBtn.addEventListener('click', () => this.captureAndAnalyze());
        if (stopBtn) stopBtn.addEventListener('click', () => this.stopCamera());
    }
    
    async startCamera() {
        try {
            this.stream = await navigator.mediaDevices.getUserMedia({ video: true });
            this.video.srcObject = this.stream;
            
            this.updateButtonStates(false, true, true);
            this.updateStatus('Camera started - Ready to capture');
            
            // Setup canvas overlay
            if (this.canvas && this.video) {
                this.canvas.width = this.video.videoWidth || 400;
                this.canvas.height = this.video.videoHeight || 300;
            }
        } catch (error) {
            console.error('Error accessing camera:', error);
            this.updateStatus('Camera access denied');
        }
    }
    
    stopCamera() {
        if (this.stream) {
            this.stream.getTracks().forEach(track => track.stop());
            this.stream = null;
            this.video.srcObject = null;
        }
        
        this.updateButtonStates(true, false, false);
        this.updateStatus('Camera stopped');
        
        if (this.ctx) {
            this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);
        }
    }
    
    captureAndAnalyze() {
        if (!this.stream || this.isAnalyzing) return;
        
        this.isAnalyzing = true;
        this.updateStatus('Analyzing face...');
        
        // Simulate face detection and analysis
        setTimeout(() => {
            this.performAnalysis();
            this.isAnalyzing = false;
        }, 2000);
    }
    
    performAnalysis() {
        // Simulated analysis results
        const faceShapes = ['Oval', 'Round', 'Square', 'Heart', 'Oblong'];
        const skinTones = ['Fair', 'Light', 'Medium', 'Tan', 'Deep'];
        const colorPalettes = {
            'Fair': ['#FFE4E1', '#F0F8FF', '#E6E6FA', '#F5F5DC'],
            'Light': ['#FFEFD5', '#FFE4B5', '#FFF8DC', '#F0E68C'],
            'Medium': ['#DEB887', '#F4A460', '#D2691E', '#CD853F'],
            'Tan': ['#A0522D', '#D2691E', '#B8860B', '#DAA520'],
            'Deep': ['#8B4513', '#A0522D', '#CD853F', '#D2691E']
        };
        
        const detectedFaceShape = faceShapes[Math.floor(Math.random() * faceShapes.length)];
        const detectedSkinTone = skinTones[Math.floor(Math.random() * skinTones.length)];
        const recommendedColors = colorPalettes[detectedSkinTone] || colorPalettes['Medium'];
        
        // Update UI with results
        this.displayResults(detectedFaceShape, detectedSkinTone, recommendedColors);
        
        // Draw analysis overlay
        this.drawAnalysisOverlay();
        
        this.updateStatus('Analysis complete');
    }
    
    displayResults(faceShape, skinTone, colors) {
        const faceShapeResult = document.getElementById('face-shape-result');
        const skinToneResult = document.getElementById('skin-tone-result');
        const recommendedColorsEl = document.getElementById('recommended-colors');
        
        if (faceShapeResult) {
            faceShapeResult.innerHTML = `
                <p><strong>Detected Face Shape:</strong> ${faceShape}</p>
                <p>Recommended styles for ${faceShape.toLowerCase()} faces include balanced proportions and complementary angles.</p>
            `;
        }
        
        if (skinToneResult) {
            skinToneResult.innerHTML = `
                <p><strong>Skin Tone:</strong> ${skinTone}</p>
                <p>Your ${skinTone.toLowerCase()} complexion works beautifully with warm and cool undertones.</p>
            `;
        }
        
        if (recommendedColorsEl) {
            const colorGrid = recommendedColorsEl.querySelector('.color-preview-grid');
            if (colorGrid) {
                colorGrid.innerHTML = colors.map(color => `
                    <div class="color-preview-item" style="background-color: ${color}" title="${color}"></div>
                `).join('');
            } else {
                recommendedColorsEl.innerHTML = `
                    <div class="color-preview-grid">
                        ${colors.map(color => `
                            <div class="color-preview-item" style="background-color: ${color}; width: 40px; height: 40px; border-radius: 50%; display: inline-block; margin: 5px;" title="${color}"></div>
                        `).join('')}
                    </div>
                `;
            }
        }
        
        // Update hidden form fields
        const faceShapeInput = document.getElementById('face-shape-input');
        const skinToneInput = document.getElementById('skin-tone-input');
        const saveForm = document.getElementById('save-form');
        
        if (faceShapeInput) faceShapeInput.value = faceShape;
        if (skinToneInput) skinToneInput.value = skinTone;
        if (saveForm) saveForm.style.display = 'block';
    }
    
    drawAnalysisOverlay() {
        if (!this.ctx || !this.canvas) return;
        
        // Clear previous drawings
        this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);
        
        // Set canvas size to match video
        if (this.video.videoWidth && this.video.videoHeight) {
            this.canvas.width = this.video.videoWidth;
            this.canvas.height = this.video.videoHeight;
        }
        
        // Draw face detection rectangle (simulated)
        const centerX = this.canvas.width / 2;
        const centerY = this.canvas.height / 2;
        const rectWidth = this.canvas.width * 0.6;
        const rectHeight = this.canvas.height * 0.7;
        
        this.ctx.strokeStyle = '#F59E0B';
        this.ctx.lineWidth = 3;
        this.ctx.strokeRect(
            centerX - rectWidth / 2,
            centerY - rectHeight / 2,
            rectWidth,
            rectHeight
        );
        
        // Add detection points
        const points = [
            { x: centerX - rectWidth / 4, y: centerY - rectHeight / 4 }, // Left eye
            { x: centerX + rectWidth / 4, y: centerY - rectHeight / 4 }, // Right eye
            { x: centerX, y: centerY }, // Nose
            { x: centerX, y: centerY + rectHeight / 4 } // Mouth
        ];
        
        this.ctx.fillStyle = '#F59E0B';
        points.forEach(point => {
            this.ctx.beginPath();
            this.ctx.arc(point.x, point.y, 4, 0, 2 * Math.PI);
            this.ctx.fill();
        });
    }
    
    updateButtonStates(startEnabled, captureEnabled, stopEnabled) {
        const startBtn = document.getElementById('start-camera');
        const captureBtn = document.getElementById('capture-photo');
        const stopBtn = document.getElementById('stop-camera');
        
        if (startBtn) startBtn.disabled = !startEnabled;
        if (captureBtn) captureBtn.disabled = !captureEnabled;
        if (stopBtn) stopBtn.disabled = !stopEnabled;
    }
    
    updateStatus(message) {
        const statusEl = document.getElementById('analysis-status');
        if (statusEl) {
            statusEl.textContent = message;
        }
    }
}

// Initialize face analysis when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new FaceAnalysis();
});