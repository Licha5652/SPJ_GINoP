document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('particles-canvas');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');

    let particles = [];

    const image = new Image();
    image.src = '/ginop/public/assets/img/logo-spj.png'; // AJUSTAR SI CAMBIA

    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;

    image.onload = function () {

        const offCanvas = document.createElement('canvas');
        const offCtx = offCanvas.getContext('2d');

        // Escala del logo
        const scale = 0.6;

        offCanvas.width = image.width * scale;
        offCanvas.height = image.height * scale;

        offCtx.drawImage(image, 0, 0, offCanvas.width, offCanvas.height);

        const imageData = offCtx.getImageData(0, 0, offCanvas.width, offCanvas.height);
        const data = imageData.data;

        const offsetX = (canvas.width - offCanvas.width) / 2;
        const offsetY = (canvas.height - offCanvas.height) / 2;

        particles = [];

        for (let y = 0; y < offCanvas.height; y += 3) {
            for (let x = 0; x < offCanvas.width; x += 3) {

                const index = (y * offCanvas.width + x) * 4;

                const r = data[index];
                const g = data[index + 1];
                const b = data[index + 2];
                const alpha = data[index + 3];

                // ignorar blancos (fondo)
                const brightness = (r + g + b) / 3;

                if (alpha > 100 && brightness < 240) {

                    particles.push({
                        x: offsetX + x,
                        y: offsetY + y,
                        baseX: offsetX + x,
                        baseY: offsetY + y,
                        vx: (Math.random() - 0.5) * 0.5,
                        vy: (Math.random() - 0.5) * 0.5,
                        size: 1.5
                    });
                }
            }
        }

        animate();
    };

    function draw() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        particles.forEach(p => {
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
            ctx.fillStyle = "rgba(120, 210, 255, 0.9)";
            ctx.fill();
        });
    }

    function update() {
        particles.forEach(p => {

            // pequeño movimiento orgánico
            p.x += p.vx;
            p.y += p.vy;

            // volver a posición original suavemente
            p.x += (p.baseX - p.x) * 0.02;
            p.y += (p.baseY - p.y) * 0.02;
        });
    }

    function animate() {
        draw();
        update();
        requestAnimationFrame(animate);
    }

});