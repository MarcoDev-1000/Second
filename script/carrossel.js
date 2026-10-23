/*
 * Carrossel das salas: usa scroll-snap do CSS e este script só cuida
 * dos botões anterior/próximo, dos pontos e do teclado (setas).
 */
document.querySelectorAll('[data-carrossel]').forEach((carrossel) => {
    const faixa = carrossel.querySelector('.carrossel_faixa');
    if (!faixa) return;

    const slides = faixa.querySelectorAll('.carrossel_slide');
    const prev = carrossel.querySelector('.carrossel_prev');
    const next = carrossel.querySelector('.carrossel_next');
    const pontos = carrossel.querySelectorAll('.carrossel_ponto');

    const indiceAtual = () => Math.round(faixa.scrollLeft / faixa.clientWidth);

    const irPara = (i) => {
        const alvo = Math.max(0, Math.min(slides.length - 1, i));
        faixa.scrollTo({ left: alvo * faixa.clientWidth });
    };

    const atualizar = () => {
        const i = indiceAtual();
        if (prev) prev.disabled = i <= 0;
        if (next) next.disabled = i >= slides.length - 1;
        pontos.forEach((p, n) => p.classList.toggle('ativo', n === i));
    };

    prev?.addEventListener('click', () => irPara(indiceAtual() - 1));
    next?.addEventListener('click', () => irPara(indiceAtual() + 1));
    pontos.forEach((p, n) => p.addEventListener('click', () => irPara(n)));

    faixa.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') { e.preventDefault(); irPara(indiceAtual() - 1); }
        if (e.key === 'ArrowRight') { e.preventDefault(); irPara(indiceAtual() + 1); }
    });

    let pendente;
    faixa.addEventListener('scroll', () => {
        clearTimeout(pendente);
        pendente = setTimeout(atualizar, 60);
    }, { passive: true });

    window.addEventListener('resize', atualizar);
    atualizar();
});
