import React, { useEffect, useRef } from 'react';

export default function Cursor() {
  const dotRef = useRef(null);
  const ringRef = useRef(null);

  useEffect(() => {
    const dot = dotRef.current;
    const ring = ringRef.current;
    let mx = 0, my = 0, rx = 0, ry = 0;
    let raf;

    const onMove = (e) => {
      mx = e.clientX;
      my = e.clientY;
    };

    const attachHover = (el) => {
      el.addEventListener('mouseenter', () => {
        dot.classList.add('expanded');
        ring.classList.add('expanded');
      });
      el.addEventListener('mouseleave', () => {
        dot.classList.remove('expanded');
        ring.classList.remove('expanded');
      });
    };

    const targets = 'a, button, .pill, .btn-visit, .btn-info, .social-btn';
    const apply = () => document.querySelectorAll(targets).forEach(attachHover);

    const loop = () => {
      rx += (mx - rx) * 0.14;
      ry += (my - ry) * 0.14;
      dot.style.transform = `translate(calc(${mx}px - 50%),calc(${my}px - 50%))`;
      ring.style.transform = `translate(calc(${rx}px - 50%),calc(${ry}px - 50%))`;
      raf = requestAnimationFrame(loop);
    };

    document.addEventListener('mousemove', onMove);
    apply();
    const observer = new MutationObserver(apply);
    observer.observe(document.body, { childList: true, subtree: true });
    loop();

    return () => {
      document.removeEventListener('mousemove', onMove);
      observer.disconnect();
      cancelAnimationFrame(raf);
    };
  }, []);

  return (
    <>
      <div className="cursor-dot" ref={dotRef}></div>
      <div className="cursor-ring" ref={ringRef}></div>
    </>
  );
}
