document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.createElement('canvas');
    canvas.id = 'click-spark-canvas';
    Object.assign(canvas.style, {
        position: 'fixed',
        top: '0',
        left: '0',
        width: '100vw',
        height: '100vh',
        pointerEvents: 'none',
        zIndex: '999999'
    });
    document.body.appendChild(canvas);

    const ctx = canvas.getContext('2d');
    let sparks = [];
    
    // Default config
    const sparkSize = 10;
    const sparkRadius = 15;
    const sparkCount = 8;
    const duration = 400;
    const easing = 'ease-out';
    const extraScale = 1.0;
    
    const easeFunc = (t) => {
        switch (easing) {
            case 'linear': return t;
            case 'ease-in': return t * t;
            case 'ease-in-out': return t < 0.5 ? 2 * t * t : -1 + (4 - 2 * t) * t;
            default: return t * (2 - t);
        }
    };

    let resizeTimeout;
    const resizeCanvas = () => {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    };
    
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(resizeCanvas, 100);
    });
    resizeCanvas();

    let animationId = null;

    const draw = (timestamp) => {
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        // Get fresh primary color from CSS variable in case theme changed
        const sparkColor = getComputedStyle(document.documentElement).getPropertyValue('--color-primary').trim() || '#FF4D2E';

        sparks = sparks.filter((spark) => {
            const elapsed = timestamp - spark.startTime;
            if (elapsed >= duration) {
                return false;
            }

            const progress = elapsed / duration;
            const eased = easeFunc(progress);

            const distance = eased * sparkRadius * extraScale;
            const lineLength = sparkSize * (1 - eased);

            const x1 = spark.x + distance * Math.cos(spark.angle);
            const y1 = spark.y + distance * Math.sin(spark.angle);
            const x2 = spark.x + (distance + lineLength) * Math.cos(spark.angle);
            const y2 = spark.y + (distance + lineLength) * Math.sin(spark.angle);

            ctx.strokeStyle = sparkColor;
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.moveTo(x1, y1);
            ctx.lineTo(x2, y2);
            ctx.stroke();

            return true;
        });

        if (sparks.length > 0) {
            animationId = requestAnimationFrame(draw);
        } else {
            animationId = null;
        }
    };

    document.addEventListener('click', (e) => {
        // Trigger on interactive elements
        const isInteractive = e.target.closest('button, a, .btn, .card');
        if (!isInteractive) return;

        const x = e.clientX;
        const y = e.clientY;
        const now = performance.now();
        
        const newSparks = Array.from({ length: sparkCount }, (_, i) => ({
            x,
            y,
            angle: (2 * Math.PI * i) / sparkCount,
            startTime: now
        }));

        sparks.push(...newSparks);
        
        if (!animationId) {
            animationId = requestAnimationFrame(draw);
        }
    });
});
