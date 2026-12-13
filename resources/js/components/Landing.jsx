import React, { useEffect, useState, useRef, useCallback } from 'react';
import { fetchSiteContent, trackVisit, visitCount } from '../lib/api';
import Cursor from './Cursor';
import Particles from './Particles';
import LinkCard from './LinkCard';
import SocialLinks from './SocialLinks';

export default function Landing() {
  const [visits, setVisits] = useState(0);
  const [site, setSite] = useState(() => window.__INITIAL_SITE_CONTENT__ || null);
  const [sections, setSections] = useState(() => window.__INITIAL_SECTIONS__ || {});
  const [ticker, setTicker] = useState(() => window.__INITIAL_FEATURES__ ? {
    enabled: window.__INITIAL_FEATURES__.ticker_enabled !== false,
    text: window.__INITIAL_FEATURES__.ticker_text || '',
    link: window.__INITIAL_FEATURES__.ticker_link || '',
  } : { enabled: true, text: '', link: '' });
  const [slides, setSlides] = useState(() => {
    if (window.__INITIAL_SITE_CONTENT__ && window.__INITIAL_SITE_CONTENT__.hero_slides && window.__INITIAL_SITE_CONTENT__.hero_slides.length > 0) {
      return window.__INITIAL_SITE_CONTENT__.hero_slides;
    }
    return [];
  });
  const [active, setActive] = useState(0);
  const timerRef = useRef(null);

  const startTimer = useCallback(() => {
    clearInterval(timerRef.current);
    timerRef.current = setInterval(() => {
      setActive((prev) => (prev + 1) % Math.max(slides.length, 1));
    }, 5000);
  }, [slides.length]);

  useEffect(() => {
    setVisits(visitCount());
    trackVisit();
    fetchSiteContent()
      .then((data) => {
        if (data && data.success) {
          setSite(data);
          if (Array.isArray(data.hero_slides)) {
            setSlides(data.hero_slides);
          }
          if (data.sections) {
            setSections((prev) => ({ ...prev, ...data.sections }));
          }
        }
      })
      .catch(() => { });
    fetch('/api/features')
      .then((res) => res.json())
      .then((data) => {
        if (data && data.success && data.features) {
          setTicker({
            enabled: data.features.ticker_enabled !== false,
            text: data.features.ticker_text || '',
            link: data.features.ticker_link || '',
          });
        }
      })
      .catch(() => { });
  }, []);

  useEffect(() => {
    startTimer();
    return () => clearInterval(timerRef.current);
  }, [startTimer]);

  const links = Array.isArray(site?.links) ? site.links : [];
  const socials = Array.isArray(site?.social_links) ? site.social_links : [];
  const coffeeEnabled = sections.coffee_enabled !== undefined
    ? Boolean(sections.coffee_enabled)
    : (site?.coffee_enabled !== undefined ? Boolean(site.coffee_enabled) : true);
  const footerBrand = site?.site?.name ?? '';
  const footerCopyright = site?.site?.copyright ?? '';
  const heroTitle = site?.hero?.title ?? '';
  const subtitleHtml =
    site?.hero?.subtitle && String(site.hero.subtitle).trim() ? site.hero.subtitle : '';

  const secOn = (key) => sections[key] !== false;
  const showTicker = secOn('hero_enabled') && ticker.enabled && !!ticker.text;

  return (
    <>
      {showTicker && (
        ticker.link ? (
          <a className="detail-ticker" href={ticker.link} aria-label={`Open: ${ticker.text}`}>
            <span className="detail-ticker__window">
              <span className="detail-ticker__track">
                {Array(10).fill(ticker.text).map((txt, i) => (
                  <span key={i} aria-hidden={i > 0 ? "true" : undefined}>{txt}</span>
                ))}
              </span>
            </span>
          </a>
        ) : (
          <div className="detail-ticker" role="status">
            <span className="detail-ticker__window">
              <span className="detail-ticker__track">
                {Array(10).fill(ticker.text).map((txt, i) => (
                  <span key={i} aria-hidden={i > 0 ? "true" : undefined}>{txt}</span>
                ))}
              </span>
            </span>
          </div>
        )
      )}

      {secOn('hero_enabled') && slides.length > 0 && (
        <div className={`hero-banner${showTicker ? ' hero-banner--ticker' : ''}`} aria-label="Hero images">
          <div className="hero-banner__slides">
            {slides.map((slide, i) => {
              const img = <img src={slide.image} alt={slide.alt || ''} loading={i === 0 ? 'eager' : 'lazy'} decoding="async" />;
              return (
                <div
                  key={i}
                  className={`hero-banner__slide${i === active ? ' active' : ''}`}
                >
                  {slide.link ? (
                    <a className="hero-banner__link" href={slide.link} target="_blank" rel="noopener noreferrer">
                      {img}
                    </a>
                  ) : (
                    img
                  )}
                </div>
              );
            })}
          </div>
          {slides.length > 1 && (
            <div className="hero-banner__dots">
              {slides.map((_, i) => (
                <button
                  key={i}
                  className={`hero-banner__dot${i === active ? ' active' : ''}`}
                  onClick={() => { setActive(i); startTimer(); }}
                  aria-label={`Go to slide ${i + 1}`}
                  type="button"
                />
              ))}
            </div>
          )}
        </div>
      )}

      <button
        type="button"
        className="back-fab"
        onClick={() => {
          if (window.__swapTo) {
            window.__swapTo('/', 'left');
          } else {
            window.location.href = '/';
          }
        }}
        aria-label="Back to home"
      >
        <i className="fa-solid fa-arrow-left"></i>
        <span>Home</span>
      </button>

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

      <div className={`container${showTicker ? ' container--ticker' : ''}`}>
        {secOn('title_enabled') && heroTitle && (
          <div className="title-wrap"><h1 className="title" style={{ marginTop: 8 }}>{heroTitle}</h1></div>
        )}

        {secOn('subtitle_enabled') && subtitleHtml && (
          <p
            className="subtitle"
            dangerouslySetInnerHTML={{ __html: subtitleHtml }}
          ></p>
        )}

        {secOn('links_enabled') && links.length > 0 && (
          <section className="link-list" aria-label="Main links">
            {links.map((link, i) => <LinkCard key={link.url + link.title} link={link} index={i} />)}
          </section>
        )}

        {coffeeEnabled && (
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
        )}

        {secOn('socials_enabled') && socials.length > 0 && <SocialLinks items={socials} />}

        <footer className="footer" aria-label="Footer">
          <span className="footer-copy">&copy; {new Date().getFullYear()} {footerBrand} {footerCopyright}</span>
          <div className="visit-pill"><i className="fa-solid fa-eye"></i> <span>{visits.toLocaleString()}</span> visits</div>
        </footer>
      </div>
    </>
  );
}
