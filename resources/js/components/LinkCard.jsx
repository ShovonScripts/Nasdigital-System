import React from 'react';

export default function LinkCard({ link, index }) {
  const [open, setOpen] = React.useState(false);

  return (
    <article
      className={`link-card${open ? ' open' : ''}`}
      style={{ animationDelay: `${index * 0.08}s` }}
    >
      <div className="card-row">
        <div className="card-left">
          <div className="card-ico"><i className={link.icon}></i></div>
          <div className="card-meta">
            <div className="card-title">{link.title}</div>
            <div className="card-sub">{link.sub}</div>
          </div>
        </div>
        <div className="card-right">
          <a className="btn-visit" href={link.url} target="_blank" rel="noopener noreferrer">
            <span>Visit</span><i className="fa-solid fa-arrow-up-right-from-square"></i>
          </a>
          <button
            className="btn-info"
            type="button"
            aria-label="Info"
            onClick={() => setOpen(!open)}
          >
            <i className="fa-solid fa-chevron-right"></i>
          </button>
        </div>
      </div>
      <div className="card-about"><div className="card-about-inner">{link.about}</div></div>
    </article>
  );
}