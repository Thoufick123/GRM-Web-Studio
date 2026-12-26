document.addEventListener('DOMContentLoaded', () => {
    const scroller = document.querySelector('.scroll-stack-scroller');
    if (!scroller) return;

    const cards = Array.from(document.querySelectorAll('.scroll-stack-card'));
    if (!cards.length) return;

    const endElement = document.querySelector('.scroll-stack-end');

    // Config options corresponding to React props
    const itemDistance = 100;
    const itemScale = 0.03;
    const itemStackDistance = 30;
    const stackPosition = '20%'; 
    const scaleEndPosition = '10%';
    const baseScale = 0.85;
    const rotationAmount = 0;

    const parsePercentage = (value, containerHeight) => {
        if (typeof value === 'string' && value.includes('%')) {
            return (parseFloat(value) / 100) * containerHeight;
        }
        return parseFloat(value);
    };

    const calculateProgress = (scrollTop, start, end) => {
        if (scrollTop < start) return 0;
        if (scrollTop > end) return 1;
        return (scrollTop - start) / (end - start);
    };

    // Use global Lenis instance if available
    const lenis = window.lenis;

    const cardOffsets = [];
    let endElementOffset = 0;
    let containerHeight = window.innerHeight;

    const updateOffsets = () => {
        containerHeight = window.innerHeight;
        
        // Remove transform briefly to calculate natural position
        cards.forEach(card => card.style.transform = 'none');
        
        cards.forEach((card, i) => {
            if (i < cards.length - 1) {
                card.style.marginBottom = `${itemDistance}px`;
            }
            
            const rect = card.getBoundingClientRect();
            cardOffsets[i] = rect.top + window.scrollY;
        });

        if (endElement) {
            const endRect = endElement.getBoundingClientRect();
            endElementOffset = endRect.top + window.scrollY;
        }
        
        updateTransforms();
    };

    const updateTransforms = () => {
        const scrollTop = window.scrollY;
        const stackPositionPx = parsePercentage(stackPosition, containerHeight);
        const scaleEndPositionPx = parsePercentage(scaleEndPosition, containerHeight);

        cards.forEach((card, i) => {
            const cardTop = cardOffsets[i];
            const triggerStart = cardTop - stackPositionPx - (itemStackDistance * i);
            const triggerEnd = cardTop - scaleEndPositionPx;
            const pinStart = cardTop - stackPositionPx - (itemStackDistance * i);
            const pinEnd = endElementOffset - (containerHeight / 2);

            const scaleProgress = calculateProgress(scrollTop, triggerStart, triggerEnd);
            const targetScale = baseScale + (i * itemScale);
            const scale = 1 - (scaleProgress * (1 - targetScale));
            const rotation = rotationAmount ? i * rotationAmount * scaleProgress : 0;

            let translateY = 0;
            const isPinned = scrollTop >= pinStart && scrollTop <= pinEnd;

            if (isPinned) {
                translateY = scrollTop - cardTop + stackPositionPx + (itemStackDistance * i);
            } else if (scrollTop > pinEnd) {
                translateY = pinEnd - cardTop + stackPositionPx + (itemStackDistance * i);
            }

            const transform = `translate3d(0, ${translateY}px, 0) scale(${scale}) rotate(${rotation}deg)`;
            card.style.transform = transform;
            card.style.willChange = 'transform';
        });
    };

    window.addEventListener('resize', updateOffsets);
    window.addEventListener('scroll', updateTransforms, { passive: true });
    
    // Initial measurement
    setTimeout(updateOffsets, 100);

    if (lenis) {
        lenis.on('scroll', updateTransforms);
    }
});
