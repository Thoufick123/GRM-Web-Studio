<script>
const GLOBAL_TEAM_GAP = <?= (int)($globalTeamGap ?? 35) ?>;
const GLOBAL_TEAM_HEIGHT = <?= (int)($globalTeamImgHeight ?? 250) ?>;

const CARD_THEME_PALETTES = {
    purple: { grad: 'linear-gradient(135deg, #a855f7 0%, #f3e8ff 100%)', accent: '#a855f7' },
    blue:   { grad: 'linear-gradient(135deg, #3b82f6 0%, #eff6ff 100%)', accent: '#3b82f6' },
    orange: { grad: 'linear-gradient(135deg, #f97316 0%, #fff7ed 100%)', accent: '#f97316' },
    auto:   { grad: 'linear-gradient(135deg, #f97316 0%, #fff7ed 100%)', accent: '#f97316' }
};

function selectCardTheme(theme) {
    const input = document.getElementById('cardTheme');
    if (input) input.value = theme;

    document.querySelectorAll('.card-theme-btn').forEach(btn => {
        const isActive = btn.dataset.theme === theme;
        btn.classList.toggle('btn-primary', isActive);
        btn.classList.toggle('text-white', isActive);
        btn.classList.toggle('border-primary', isActive);
        btn.classList.toggle('btn-white', !isActive);
        btn.classList.toggle('bg-white', !isActive);
        btn.classList.toggle('text-dark', !isActive);
    });

    updateTeamCardPreview();
}

function selectCardTextTheme(theme) {
    const input = document.getElementById('cardTextTheme');
    if (input) input.value = theme;

    document.querySelectorAll('.card-text-theme-btn').forEach(btn => {
        const isActive = btn.dataset.textTheme === theme;
        btn.classList.toggle('btn-primary', isActive);
        btn.classList.toggle('text-white', isActive);
        btn.classList.toggle('border-primary', isActive);
        btn.classList.toggle('btn-white', !isActive);
        btn.classList.toggle('bg-white', !isActive);
        btn.classList.toggle('text-dark', !isActive);
    });

    updateTeamCardPreview();
}

function updateTeamCardPreview(overridePhotoSrc = null) {
    const gapVal = document.getElementById('imageTextGap')?.value;
    const heightVal = document.getElementById('imageMaxHeight')?.value;
    const gap = (gapVal !== '' && gapVal !== undefined) ? parseInt(gapVal, 10) : GLOBAL_TEAM_GAP;
    const height = (heightVal !== '' && heightVal !== undefined) ? parseInt(heightVal, 10) : GLOBAL_TEAM_HEIGHT;

    const content = document.getElementById('previewCardContent');
    const img = document.getElementById('previewCardImg');
    const placeholder = document.getElementById('previewCardPlaceholder');
    const badge = document.getElementById('previewMetricsBadge');

    if (content) content.style.paddingTop = gap + 'px';
    if (img) img.style.maxHeight = height + 'px';
    if (badge) badge.textContent = `Gap: ${gap}px | Img: ${height}px`;

    const nameEl = document.getElementById('previewCardName');
    const roleEl = document.getElementById('previewCardRole');
    const bioEl = document.getElementById('previewCardBio');
    if (nameEl) nameEl.textContent = document.getElementById('name')?.value || 'Team Member';
    if (roleEl) roleEl.textContent = document.getElementById('role')?.value || 'Full Stack Developer';
    if (bioEl) bioEl.textContent = document.getElementById('bio')?.value || 'Passionate developer focused on building clean and efficient solutions.';

    // Background theme / custom color
    const theme = document.getElementById('cardTheme')?.value || 'auto';
    const customColor = document.getElementById('cardColor')?.value || '#f97316';
    const palette = theme === 'custom'
        ? { grad: `linear-gradient(135deg, ${customColor} 0%, ${customColor}24 100%)`, accent: customColor }
        : (CARD_THEME_PALETTES[theme] || CARD_THEME_PALETTES.auto);

    const bgEl = document.getElementById('previewCardBg');
    const idxEl = document.getElementById('previewCardIndex');
    if (bgEl) bgEl.style.background = palette.grad;
    if (idxEl) {
        idxEl.style.color = palette.accent;
        idxEl.style.borderColor = palette.accent;
    }
    if (roleEl) roleEl.style.color = palette.accent;

    // Text color theme / custom color
    const textTheme = document.getElementById('cardTextTheme')?.value || 'auto';
    const customTextColor = document.getElementById('cardTextColor')?.value || '#0f172a';
    if (nameEl) nameEl.style.color = textTheme === 'custom' ? customTextColor : '#0f172a';
    if (bioEl) bioEl.style.color = textTheme === 'custom' ? customTextColor : '#475569';

    if (overridePhotoSrc !== null && img && placeholder) {
        if (overridePhotoSrc) {
            img.src = overridePhotoSrc;
            img.style.display = 'block';
            placeholder.style.display = 'none';
        } else {
            img.style.display = 'none';
            placeholder.style.display = 'flex';
        }
    }

    const showStars = document.getElementById('showStars')?.checked ?? true;
    const rating = parseInt(document.getElementById('starRating')?.value || '5', 10);
    const starsWrap = document.getElementById('previewCardStars');
    if (starsWrap) {
        starsWrap.style.display = showStars ? 'flex' : 'none';
        starsWrap.querySelectorAll('.preview-star-icon').forEach(star => {
            const val = parseInt(star.dataset.star, 10);
            star.style.color = val <= rating ? '#FF532E' : '#CBD5E1';
        });
    }

    // Social icons preview
    const socialWrap = document.getElementById('previewCardSocial');
    if (socialWrap) {
        let iconsHtml = '';
        [
            { id: 'linkedin', activeId: 'linkedin_active', icon: 'fa-brands fa-linkedin' },
            { id: 'twitter',  activeId: 'twitter_active',  icon: 'fa-brands fa-twitter' },
            { id: 'github',   activeId: 'github_active',   icon: 'fa-brands fa-github' }
        ].forEach(s => {
            const val = document.getElementById(s.id)?.value?.trim();
            const isAct = document.getElementById(s.activeId)?.checked;
            if (val && isAct) {
                iconsHtml += `<span style="width: 32px; height: 32px; border-radius: 50%; background: #f1f5f9; color: #475569; display: inline-flex; align-items: center; justify-content: center; font-size: 0.9rem;"><i class="${s.icon}"></i></span>`;
            }
        });
        socialWrap.innerHTML = iconsHtml;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    ['name', 'role', 'bio', 'linkedin', 'twitter', 'github'].forEach(id => {
        document.getElementById(id)?.addEventListener('input', () => updateTeamCardPreview());
    });
    ['linkedin_active', 'twitter_active', 'github_active'].forEach(id => {
        document.getElementById(id)?.addEventListener('change', () => updateTeamCardPreview());
    });
    updateTeamCardPreview();
}

function selectCardTextTheme(theme) {
    const input = document.getElementById('cardTextTheme');
    if (input) input.value = theme;

    document.querySelectorAll('.card-text-theme-btn').forEach(btn => {
        const isActive = btn.dataset.textTheme === theme;
        btn.classList.toggle('btn-primary', isActive);
        btn.classList.toggle('text-white', isActive);
        btn.classList.toggle('border-primary', isActive);
        btn.classList.toggle('btn-white', !isActive);
        btn.classList.toggle('bg-white', !isActive);
        btn.classList.toggle('text-dark', !isActive);
    });

    updateTeamCardPreview();
});
</script>
