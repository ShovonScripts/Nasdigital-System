import React, { useEffect, useState } from 'react';
import { PILLS } from '../lib/data';
import { trackVisit } from '../lib/api';
import FeatureCards from './FeatureCards';
import Cursor from './Cursor';
import Particles from './Particles';

const FALLBACK = {
  image: '/nasir.jpg',
  image_alt: 'Nasir Uddin',
  name: 'Mr Nas',
  title: 'Nas Digital',
  eyebrow: 'Digital Growth Studio',
  description:
    'Helping entrepreneurs build digital income and grow their brands with clear systems, creative strategy, and disciplined execution.',
  content_enabled: true,
  title_enabled: true,
};

const SECTION_FALLBACK = {
  pills_enabled: true,
  cards_enabled: true,
  cards_eyebrow: 'Explore',
  cards_heading: 'Featured',
  contact_enabled: true,
  contact_title: 'Get in Touch',
  contact_subtitle: "Have a project in mind or need assistance? We're here to help.",
  contact_button: 'Start a Conversation',
  chatbot_enabled: true,
  swap_fab_enabled: true,
  swap_fab_label: 'Swap for Details',
  scroll_label: 'Scroll',
};

function swapToDetails() {
  if (window.__swapTo) {
    window.__swapTo('/details');
  } else {
    window.location.href = '/details';
  }
}

export default function Features() {
  const [feat, setFeat] = useState(() => window.__INITIAL_FEATURES__ || FALLBACK);
  const [pills, setPills] = useState(() => window.__INITIAL_PILLS__ && window.__INITIAL_PILLS__.length ? window.__INITIAL_PILLS__ : PILLS);
  const [sections, setSections] = useState(() => ({ ...SECTION_FALLBACK, ...(window.__INITIAL_SECTIONS__ || {}) }));

  useEffect(() => {
    trackVisit();
    fetch('/api/features')
      .then((res) => res.json())
      .then((data) => {
        if (data && data.success && data.features) {
          const f = data.features;
          setFeat({
            image: f.image || FALLBACK.image,
            image_alt: f.image_alt !== undefined ? f.image_alt : FALLBACK.image_alt,
            name: f.name !== undefined ? f.name : FALLBACK.name,
            title: f.title !== undefined ? f.title : FALLBACK.title,
            eyebrow: f.eyebrow !== undefined ? f.eyebrow : FALLBACK.eyebrow,
            description: f.description !== undefined ? f.description : FALLBACK.description,
            content_enabled: Boolean(f.content_enabled),
            title_enabled: f.title_enabled !== undefined ? Boolean(f.title_enabled) : true,
          });
        }
        if (data && data.success && data.sections) {
          setSections((prev) => ({ ...prev, ...data.sections }));
        }
      })
      .catch(() => {});
    fetch('/api/site-content')
      .then((res) => res.json())
      .then((data) => {
        if (data && data.success && data.pills && data.pills.length > 0) {
          setPills(data.pills);
        }
      })
      .catch(() => {});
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

      {sections.swap_fab_enabled && (
        <button type="button" className="swap-fab" onClick={swapToDetails} aria-label="Swap to view details">
          <span>{sections.swap_fab_label || 'Swap for Details'}</span>
          <i className="fa-solid fa-chevron-right" aria-hidden="true"></i>
        </button>
      )}

      <main className="feat-main">
        <section className="feat-hero" aria-label="Introduction">
          <div className="feat-img-wrap">
            <div className="feat-img-inner">
              <img src={feat.image} alt={feat.image_alt} loading="eager" decoding="async" />
            </div>
            <div className="feat-badge">
              <h2>{feat.name}</h2>
              <div className="feat-badge-line"></div>
            </div>
          </div>
          {feat.content_enabled && (
            <div className="feat-content">
              {feat.eyebrow && <p className="feat-eyebrow">{feat.eyebrow}</p>}
              {feat.title_enabled && feat.title && <h1 className="feat-title">{feat.title}</h1>}
              {((feat.title_enabled && feat.title) || feat.description) && <div className="feat-line" aria-hidden="true"></div>}
              {feat.description && <p className="feat-desc" dangerouslySetInnerHTML={{ __html: feat.description }} />}
              <div className="feat-scroll" aria-hidden="true">
                <span>{sections.scroll_label || 'Scroll'}</span>
                <i className="fa-solid fa-chevron-down"></i>
              </div>
            </div>
          )}
        </section>
        {sections.pills_enabled && pills.length > 0 && (
          <div className="feat-pill-row">
            {pills.map((pill) => (
              <a className="pill" key={pill.label} href={pill.url} target="_blank" rel="noopener noreferrer" aria-label={pill.label}>
                <i className={pill.icon}></i><span>{pill.label}</span>
              </a>
            ))}
          </div>
        )}
        <FeatureCards
          cardsEnabled={sections.cards_enabled}
          contactEnabled={sections.contact_enabled}
          header={{ eyebrow: sections.cards_eyebrow, heading: sections.cards_heading }}
          contactTexts={{ title: sections.contact_title, subtitle: sections.contact_subtitle, button: sections.contact_button }}
        />
      </main>
    </>
  );
}
