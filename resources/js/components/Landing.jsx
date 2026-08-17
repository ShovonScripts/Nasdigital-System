import React, { useEffect, useState } from 'react';
import { LINKS, PILLS, SOCIALS } from '../lib/data';
import { trackVisit, visitCount } from '../lib/api';
import Cursor from './Cursor';
import Particles from './Particles';
import LinkCard from './LinkCard';

export default function Landing() {
  const [visits, setVisits] = useState(0);

  useEffect(() => {
    setVisits(visitCount());
    trackVisit();
  }, []);

  return (
    <>
      <Cursor />

      <div className="bg-wrap" aria-hidden="true">
        <div className="bg-gradient"></div>
        <div className="orb"></div>
        <div className="orb"></div>
        <div className="orb"></div>
        <div className="grid-overlay"></div>
        <div className="shimmer-line"></div>
        <Particles />
      </div>

      <div className="container">
        <div className="hero-card">
          <div className="hero-img-wrap">
            <img src="/nasir.jpg" alt="Nasir Uddin" loading="eager" decoding="async" />
          </div>
          <div className="hero-badge">
            <h2>Mr Nas</h2>
            <div className="hero-badge-line"></div>
          </div>
        </div>

        <div className="title-wrap"><h1 className="title" style={{ marginTop: 8 }}>Nas Digital</h1></div>

        <p className="subtitle">
          Founder of Nasir Digital Consultancy Ltd UK &amp; creator of Nas Digital Growth.
          Helping entrepreneurs build digital income and grow their brands with clear systems,
          creative strategy, and disciplined execution. Explore our{' '}
          <a href="https://nashub.uk">NasHub portfolio builder</a>,{' '}
          <a href="https://studio.nasdigital.uk/">creative studio</a>, and{' '}
          <a href="https://www.nasdigitalgrowth.com/">digital growth blueprint</a>.
        </p>

        <div className="pill-row">
          {PILLS.map((pill) => (
            <a className="pill" key={pill.label} href={pill.url} target="_blank" rel="noopener noreferrer" aria-label={pill.label}>
              <i className={pill.icon}></i><span>{pill.label}</span>
            </a>
          ))}
        </div>

        <section className="link-list" aria-label="Main links">
          {LINKS.map((link, i) => <LinkCard key={link.url + link.title} link={link} index={i} />)}
        </section>

        <aside className="coffee-support" aria-labelledby="coffeeTitle">
          <div className="coffee-copy">
            <h2 className="coffee-title" id="coffeeTitle">Support my work</h2>
            <p className="coffee-text">If my content helps you, you can fuel the next idea.</p>
          </div>
          <a
            className="coffee-button"
            href="https://www.buymeacoffee.com/mr.nas"
            target="_blank"
            rel="noopener noreferrer"
          >
            <img
              src="https://img.buymeacoffee.com/button-api/?text=Buy%20me%20a%20coffee&emoji=%E2%98%95&slug=mr.nas&button_colour=FFDD00&font_colour=000000&font_family=Cookie&outline_colour=000000&coffee_colour=ffffff"
              alt="Buy me a coffee"
              loading="lazy"
              decoding="async"
            />
          </a>
        </aside>

        <div className="social-row" aria-label="Social links">
          {SOCIALS.map((s) => (
            <a href={s.url} className="social-btn" key={s.label} target="_blank" rel="noopener noreferrer" aria-label={s.label}>
              <i className={s.icon}></i>
            </a>
          ))}
        </div>

        <footer className="footer" aria-label="Footer">
          <span className="footer-copy">&copy; {new Date().getFullYear()} Nas Digital</span>
          <div className="visit-pill"><i className="fa-solid fa-eye"></i> <span>{visits.toLocaleString()}</span> visits</div>
        </footer>
      </div>
    </>
  );
}