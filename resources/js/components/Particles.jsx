import React, { useEffect, useRef } from 'react';

export default function Particles() {
  const canvasRef = useRef(null);

  useEffect(() => {
    const canvas = canvasRef.current;
    const ctx = canvas.getContext('2d');
    let W, H, particles = [], raf;

    function resize() {
      W = canvas.width = window.innerWidth;
      H = canvas.height = window.innerHeight;
    }

    resize();
    window.addEventListener('resize', resize);

    class P {
      reset() {
        this.x = Math.random() * W;
        this.y = H + Math.random() * 60;
        this.r = Math.random() * 1.8 + 0.6;
        this.speed = Math.random() * 0.6 + 0.2;
        this.opacity = 0;
        this.maxOp = Math.random() * 0.5 + 0.15;
        this.life = 0;
        this.maxLife = Math.random() * 120 + 60;
        this.drift = (Math.random() - 0.5) * 0.5;
      }
      update() {
        this.life++;
        this.y -= this.speed;
        this.x += this.drift;
        if (this.life < this.maxLife * 0.15) this.opacity = (this.life / (this.maxLife * 0.15)) * this.maxOp;
        else if (this.life > this.maxLife * 0.7) this.opacity = ((this.maxLife - this.life) / (this.maxLife * 0.3)) * this.maxOp;
        else this.opacity = this.maxOp;
        if (this.life >= this.maxLife) this.reset();
      }
      draw() {
        ctx.globalAlpha = this.opacity;
        ctx.fillStyle = '#c9a227';
        ctx.shadowColor = 'rgba(201,162,39,0.6)';
        ctx.shadowBlur = 6;
        ctx.beginPath();
        ctx.arc(this.x, this.y, this.r, 0, Math.PI * 2);
        ctx.fill();
        ctx.shadowBlur = 0;
      }
    }

    const COUNT = window.innerWidth < 600 ? 28 : 50;
    for (let i = 0; i < COUNT; i++) {
      const p = new P();
      p.reset();
      p.y = Math.random() * H;
      p.life = Math.random() * p.maxLife;
      particles.push(p);
    }

    function loop() {
      ctx.clearRect(0, 0, W, H);
      particles.forEach((p) => { p.update(); p.draw(); });
      raf = requestAnimationFrame(loop);
    }
    loop();

    const onResize = () => {
      resize();
      particles.forEach((p) => { if (p.x > W) p.reset(); });
    };
    window.addEventListener('resize', onResize);

    return () => {
      cancelAnimationFrame(raf);
      window.removeEventListener('resize', resize);
      window.removeEventListener('resize', onResize);
    };
  }, []);

  return <canvas id="particleCanvas" ref={canvasRef}></canvas>;
}