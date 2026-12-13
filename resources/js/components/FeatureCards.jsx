import React, { useEffect, useRef, useState } from 'react';

function youtubeEmbedUrl(value) {
  if (!value) return null;
  const v = String(value).trim();
  if (/^[\w-]{11}$/.test(v)) return `https://www.youtube-nocookie.com/embed/${v}`;
  const m = v.match(
    /(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([\w-]{11})/
  );
  return m ? `https://www.youtube-nocookie.com/embed/${m[1]}` : null;
}

function PromoCard({ card }) {
  const Tag = card.link ? 'a' : 'div';
  const href = card.link;
  const external = href && href.startsWith('http');
  return (
    <div className="fcard fcard--promo">
      {card.title && <h2 className="fcard__title">{card.title}</h2>}
      <Tag
        className="fcard__banner"
        href={href || undefined}
        target={external ? '_blank' : undefined}
        rel={external ? 'noopener noreferrer' : undefined}
      >
        <img src={card.image} alt={card.title || 'Promotional banner'} loading="lazy" decoding="async" />
        <span className="fcard__banner-cta">
          {card.cta_label || 'Learn more'} <i className="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </span>
      </Tag>
    </div>
  );
}

function CarouselCard({ card }) {
  const images = card.options?.carousel_images || [];
  const [index, setIndex] = useState(0);
  const [paused, setPaused] = useState(false);
  const dragStartX = useRef(null);

  useEffect(() => {
    if (images.length < 2 || paused) return undefined;
    const t = setInterval(() => setIndex((v) => (v + 1) % images.length), 4000);
    return () => clearInterval(t);
  }, [images.length, paused]);

  if (!images.length) return null;

  const prev = () => setIndex((v) => (v - 1 + images.length) % images.length);
  const next = () => setIndex((v) => (v + 1) % images.length);

  const onPointerDown = (e) => {
    if (images.length < 2 || e.target.closest('button')) return;
    dragStartX.current = e.clientX;
  };

  const onPointerUp = (e) => {
    if (dragStartX.current === null) return;
    const dx = e.clientX - dragStartX.current;
    dragStartX.current = null;
    if (Math.abs(dx) > 40) {
      if (dx < 0) next();
      else prev();
    }
  };

  const onKeyDown = (e) => {
    if (images.length < 2) return;
    if (e.key === 'ArrowLeft') {
      e.preventDefault();
      prev();
    } else if (e.key === 'ArrowRight') {
      e.preventDefault();
      next();
    }
  };

  return (
    <div
      className="fcard fcard--carousel"
      onMouseEnter={() => setPaused(true)}
      onMouseLeave={() => setPaused(false)}
      onFocus={() => setPaused(true)}
      onBlur={() => setPaused(false)}
    >
      {card.title && <h2 className="fcard__title">{card.title}</h2>}
      <div
        className="fcarousel"
        data-no-swap="true"
        role="region"
        aria-roledescription="carousel"
        aria-label={card.title || 'Image carousel'}
        tabIndex={images.length > 1 ? 0 : undefined}
        onKeyDown={onKeyDown}
        onPointerDown={onPointerDown}
        onPointerUp={onPointerUp}
      >
        <div className="fcarousel__track" style={{ transform: `translateX(-${index * 100}%)` }}>
          {images.map((src, i) => (
            <img key={src + i} src={src} alt="" aria-hidden={i !== index} loading="lazy" decoding="async" />
          ))}
        </div>
        {images.length > 1 && (
          <>
            <button type="button" className="fcarousel__nav fcarousel__nav--prev" onClick={prev} aria-label="Previous slide">
              <i className="fa-solid fa-chevron-left" aria-hidden="true"></i>
            </button>
            <button type="button" className="fcarousel__nav fcarousel__nav--next" onClick={next} aria-label="Next slide">
              <i className="fa-solid fa-chevron-right" aria-hidden="true"></i>
            </button>
            <div className="fcarousel__dots">
              {images.map((_, i) => (
                <button
                  key={i}
                  type="button"
                  className={i === index ? 'is-active' : ''}
                  onClick={() => setIndex(i)}
                  aria-label={`Go to slide ${i + 1}`}
                ></button>
              ))}
            </div>
          </>
        )}
      </div>
    </div>
  );
}

function YoutubeCard({ card }) {
  const src = youtubeEmbedUrl(card.options?.youtube);
  if (!src) return null;

  return (
    <div className="fcard fcard--youtube">
      {card.title && <h2 className="fcard__title">{card.title}</h2>}
      <div className="fcard__video">
        <iframe
          src={src}
          title={card.title || 'YouTube video'}
          loading="lazy"
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
          allowFullScreen
        ></iframe>
      </div>
    </div>
  );
}

function QuoteCard({ card }) {
  const quote = card.options?.quote;
  const author = card.options?.author;
  if (!quote) return null;

  return (
    <figure className="fcard fcard--quote">
      {card.title && <h2 className="fcard__title">{card.title}</h2>}
      <blockquote>
        <i className="fa-solid fa-quote-left" aria-hidden="true"></i>
        {quote}
        <i className="fa-solid fa-quote-right" aria-hidden="true"></i>
      </blockquote>
      {author && <figcaption>{author}</figcaption>}
    </figure>
  );
}

export default function FeatureCards({
  cardsEnabled = true,
  contactEnabled = true,
  header = {},
  contactTexts = {},
}) {
  const eyebrow = header.eyebrow ?? 'Explore';
  const heading = header.heading ?? 'Featured';
  const contactTitle = contactTexts.title || 'Get in Touch';
  const contactSubtitle = contactTexts.subtitle || "Have a project in mind or need assistance? We're here to help.";
  const contactButton = contactTexts.button || 'Start a Conversation';

  const [cards, setCards] = useState([]);
  const sectionRef = useRef(null);
  const contactCtaRef = useRef(null);
  const nameInputRef = useRef(null);
  const [showContact, setShowContact] = useState(false);
  const [contactForm, setContactForm] = useState({ name: '', email: '', subject: '', message: '' });
  const [submitting, setSubmitting] = useState(false);
  const [submitStatus, setSubmitStatus] = useState(null); // 'success' | 'error' | null
  const [errorMessage, setErrorMessage] = useState('');

  useEffect(() => {
    if (!cardsEnabled) return undefined;
    fetch('/api/feature-cards')
      .then((res) => res.json())
      .then((data) => {
        if (data && data.success && Array.isArray(data.cards)) {
          setCards(data.cards);
        }
      })
      .catch(() => { });
  }, [cardsEnabled]);

  useEffect(() => {
    const el = contactCtaRef.current;
    if (!el || !contactEnabled) return undefined;
    if (!('IntersectionObserver' in window)) {
      el.classList.add('is-inview');
      return undefined;
    }
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-inview');
            io.disconnect();
          }
        });
      },
      { threshold: 0.1 }
    );
    io.observe(el);
    return () => io.disconnect();
  }, [contactEnabled]);

  useEffect(() => {
    if (!showContact) return undefined;
    const prevOverflow = document.body.style.overflow;
    document.body.style.overflow = 'hidden';
    const focusTimer = setTimeout(() => {
      if (nameInputRef.current) nameInputRef.current.focus();
    }, 60);
    const onKey = (e) => {
      if (e.key === 'Escape' && !submitting) setShowContact(false);
    };
    document.addEventListener('keydown', onKey);
    return () => {
      clearTimeout(focusTimer);
      document.body.style.overflow = prevOverflow;
      document.removeEventListener('keydown', onKey);
    };
  }, [showContact, submitting]);

  useEffect(() => {
    const section = sectionRef.current;
    if (!section || !cards.length) return undefined;

    const items = section.querySelectorAll('.fcard');
    if (!('IntersectionObserver' in window)) {
      items.forEach((el) => el.classList.add('is-inview'));
      return undefined;
    }

    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-inview');
            io.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.1, rootMargin: '0px 0px -48px 0px' }
    );

    items.forEach((el, i) => {
      el.style.transitionDelay = `${Math.min(i * 90, 400)}ms`;
      io.observe(el);
    });

    return () => io.disconnect();
  }, [cards.length]);

  const handleSubmit = async (e) => {
    e.preventDefault();
    setSubmitting(true);
    setSubmitStatus(null);
    setErrorMessage('');
    try {
      const res = await fetch('/api/contact', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
        },
        body: JSON.stringify(contactForm),
      });
      const data = await res.json().catch(() => ({}));
      if (res.ok && data.success) {
        setSubmitStatus('success');
        setContactForm({ name: '', email: '', subject: '', message: '' });
      } else {
        const firstFieldError = data?.errors ? Object.values(data.errors).flat()[0] : '';
        setErrorMessage(firstFieldError || data?.message || 'Failed to send. Please check your details and try again.');
        setSubmitStatus('error');
      }
    } catch {
      setErrorMessage('Network error. Please try again.');
      setSubmitStatus('error');
    } finally {
      setSubmitting(false);
    }
  };

  const handleChange = (e) => {
    setContactForm((prev) => ({ ...prev, [e.target.name]: e.target.value }));
  };

  if (!cardsEnabled && !contactEnabled) return null;

  return (
    <>
      {cardsEnabled && cards.length > 0 && (
        <section className={`feat-cards${cards.length === 1 ? ' feat-cards--single' : ''}`} aria-labelledby="feat-cards-title" ref={sectionRef}>
          <header className="feat-cards__header">
            {eyebrow && <p className="feat-cards__eyebrow">{eyebrow}</p>}
            <h2 className="feat-cards__heading" id="feat-cards-title">{heading}</h2>
            <div className="feat-cards__line" aria-hidden="true"></div>
          </header>
          {cards.map((card) => {
            switch (card.type) {
              case 'promo':
                return <PromoCard key={card.id} card={card} />;
              case 'carousel':
                return <CarouselCard key={card.id} card={card} />;
              case 'youtube':
                return <YoutubeCard key={card.id} card={card} />;
              case 'quote':
                return <QuoteCard key={card.id} card={card} />;
              default:
                return null;
            }
          })}
        </section>
      )}

      {/* Contact CTA Section */}
      {contactEnabled && (
        <section className="contact-cta-section" ref={contactCtaRef}>
          <div className="contact-cta-card">
            <h2 className="contact-cta-card__title">{contactTitle}</h2>
            <p className="contact-cta-card__subtitle">{contactSubtitle}</p>
            <button
              type="button"
              className="contact-cta-card__btn"
              onClick={() => {
                setSubmitStatus(null);
                setErrorMessage('');
                setShowContact(true);
              }}
              aria-label="Open contact form"
            >
              <i className="fa-solid fa-envelope" aria-hidden="true"></i>
              <span>{contactButton}</span>
              <i className="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </button>
          </div>
        </section>
      )}

      {/* Contact Modal */}
      {showContact && (
        <div
          className="contact-modal-overlay"
          data-no-swap="true"
          onClick={() => !submitting && setShowContact(false)}
          role="dialog"
          aria-modal="true"
          aria-labelledby="contact-modal-title"
        >
          <div className="contact-modal" onClick={(e) => e.stopPropagation()}>
            <header className="contact-modal__header">
              <h3 id="contact-modal-title">Contact Us</h3>
              <button type="button" className="contact-modal__close" onClick={() => !submitting && setShowContact(false)} aria-label="Close">
                <i className="fa-solid fa-xmark"></i>
              </button>
            </header>
            {submitStatus === 'success' ? (
              <div className="contact-modal__success">
                <i className="fa-solid fa-check-circle" aria-hidden="true"></i>
                <p>Thanks for reaching out! We'll get back to you soon.</p>
                <button type="button" className="btn btn--primary" onClick={() => { setShowContact(false); setSubmitStatus(null); }}>
                  Close
                </button>
              </div>
            ) : (
              <form onSubmit={handleSubmit} className="contact-form">
                <div className="contact-form__row">
                  <div className="contact-form__field">
                    <label htmlFor="contact-name">Name</label>
                    <input ref={nameInputRef} type="text" id="contact-name" name="name" value={contactForm.name} onChange={handleChange} required placeholder="Your name" disabled={submitting} />
                  </div>
                  <div className="contact-form__field">
                    <label htmlFor="contact-email">Email</label>
                    <input type="email" id="contact-email" name="email" value={contactForm.email} onChange={handleChange} required placeholder="you@example.com" disabled={submitting} />
                  </div>
                </div>
                <div className="contact-form__field">
                  <label htmlFor="contact-subject">Subject</label>
                  <input type="text" id="contact-subject" name="subject" value={contactForm.subject} onChange={handleChange} required placeholder="What's this about?" disabled={submitting} />
                </div>
                <div className="contact-form__field">
                  <label htmlFor="contact-message">Message</label>
                  <textarea id="contact-message" name="message" value={contactForm.message} onChange={handleChange} required placeholder="Tell us more..." rows={5} disabled={submitting}></textarea>
                </div>
                {submitStatus === 'error' && (
                  <div className="contact-form__error" role="alert">{errorMessage || 'Failed to send. Please try again.'}</div>
                )}
                <div className="contact-form__actions">
                  <button type="button" className="btn btn--ghost" onClick={() => setShowContact(false)} disabled={submitting}>Cancel</button>
                  <button type="submit" className="btn btn--primary" disabled={submitting}>
                    {submitting ? 'Sending...' : 'Send Message'}
                  </button>
                </div>
              </form>
            )}
          </div>
        </div>
      )}
    </>
  );
}