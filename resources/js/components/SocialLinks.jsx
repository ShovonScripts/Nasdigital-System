import React from 'react';
import { SOCIALS } from '../lib/data';

export default function SocialLinks({ items = SOCIALS }) {
  return (
    <section className="social-row" aria-label="Social links">
      {items.map((social) => (
        <a
          key={social.label}
          href={social.url}
          className="social-btn"
          target="_blank"
          rel="noopener noreferrer"
          aria-label={social.label}
          title={social.label}
        >
          <i className={social.icon} aria-hidden="true"></i>
        </a>
      ))}
    </section>
  );
}
