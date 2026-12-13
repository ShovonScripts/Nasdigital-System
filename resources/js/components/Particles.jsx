import React, { useEffect, useRef } from 'react';

export default function Particles() {
  const canvasRef = useRef(null);

  useEffect(() => {
    const canvas = canvasRef.current;
    if (!canvas) return undefined;
    const ctx = canvas.getContext('2d');
    if (!ctx) return undefined;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let W = 0;
    let H = 0;
    let particles = [];
    let raf = null;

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
      draw(useGlow) {
        ctx.globalAlpha = this.opacity;
        ctx.fillStyle = '#c9a227';
        if (useGlow) {
          ctx.shadowColor = 'rgba(201,162,39,0.6)';
          ctx.shadowBlur = 6;
        }
        ctx.beginPath();
        ctx.arc(this.x, this.y, this.r, 0, Math.PI * 2);
        ctx.fill();
        if (useGlow) ctx.shadowBlur = 0;
      }
    }

    function resize() {
      W = canvas.width = window.innerWidth;
      H = canvas.height = window.innerHeight;
      particles.forEach((p) => {
        if (p.x > W || p.y > H) p.reset();
      });
    }

    resize();

    const COUNT = W < 600 ? 24 : 48;
    for (let i = 0; i < COUNT; i++) {
      const p = new P();
      p.reset();
      p.y = Math.random() * H;
      p.life = Math.random() * p.maxLife;
      p.opacity = p.maxOp * 0.7;
      particles.push(p);
    }

    const renderFrame = () => {
      const useGlow = W >= 600;
      ctx.clearRect(0, 0, W, H);
      particles.forEach((p) => {
        if (!reducedMotion) p.update();
        p.draw(useGlow);
      });
    };

    const loop = () => {
      if (document.hidden) {
        raf = null;
        return;
      }
      renderFrame();
      raf = requestAnimationFrame(loop);
    };

    const onVisibility = () => {
      if (!document.hidden && !reducedMotion && !raf) {
        raf = requestAnimationFrame(loop);
      }
    };

    window.addEventListener('resize', resize, { passive: true });
    document.addEventListener('visibilitychange', onVisibility);

    if (reducedMotion) {
      renderFrame();
    } else {
      raf = requestAnimationFrame(loop);
    }

    return () => {
      if (raf) cancelAnimationFrame(raf);
      window.removeEventListener('resize', resize);
      document.removeEventListener('visibilitychange', onVisibility);
    };
  }, []);

  return <canvas id="particleCanvas" ref={canvasRef}></canvas>;
}