import React, { useEffect, useRef, useState } from 'react';
import { fetchHistory, requestHuman, sendMessage } from '../lib/api';

const QUESTIONS = [
  'Who is Mr. Nas?',
  'Tell me about Nas Digital.',
  'What is NasHub?',
  'How can you help my business?',
  'Can you build my website?',
  'How do I contact Mr. Nas?',
  'Can I schedule a consultation?',
];

const WELCOME = "Hello! I'm Mr. Nas's AI Assistant. How can I help you today? Feel free to ask me about his businesses, services, training programs, or anything else about Nas Digital.";

const AVATAR = 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2220%22 height=%2220%22 viewBox=%220 0 24 24%22 fill=%22none%22%3E%3Ccircle cx=%2212%22 cy=%2212%22 r=%2211%22 fill=%22%230a0a0a%22/%3E%3Cpath d=%22M7 8.5h10M7 12h6%22 stroke=%22%23c9a227%22 stroke-width=%222%22 stroke-linecap=%22round%22/%3E%3C/svg%3E';

function Icons({ name }) {
  const icons = {
    user: '<svg width="13" height="13" viewBox="0 0 24 24" fill="none"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M12 3a4 4 0 1 0 0 8 4 4 0 0 0 0-8z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
    bot: '<svg width="13" height="13" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
    send: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M22 2 11 13M22 2l-7 20-4-9-9-4 20-7z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    close: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M18 6 6 18M6 6l12 12" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>',
    chat: '<svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    minus: '<svg width="18" height="18" viewBox="0 0 16 16" fill="none"><path d="M3 8h10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>',
    human: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M12 3a4 4 0 1 0 0 8 4 4 0 0 0 0-8z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
  };
  return <span dangerouslySetInnerHTML={{ __html: icons[name] || '' }} />;
}

function fmt(dt) {
  if (!dt) return '';
  const d = new Date(dt.replace(' ', 'T') + 'Z');
  if (isNaN(d.getTime())) return '';
  let h = d.getHours();
  const m = d.getMinutes();
  const ap = h >= 12 ? 'PM' : 'AM';
  h = h % 12 || 12;
  return `${h}:${m < 10 ? '0' : ''}${m} ${ap}`;
}

function fmtMsg(t) {
  if (!t) return '';
  let out = t.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
  out = out.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
  out = out.replace(/\*(.*?)\*/g, '<em>$1</em>');
  out = out.replace(/`(.*?)`/g, '<code>$1</code>');
  out = out.replace(/\n/g, '<br>');
  out = out.replace(/(https?:\/\/[^\s<]+)/g, '<a href="$1" target="_blank" rel="noopener">$1</a>');
  return out;
}

function Message({ role, text, time, html }) {
  const who = role === 'user' ? 'user' : 'bot';
  return (
    <div className={`nasc-message is-${who}`}>
      <div className="nasc-msg-body">
        <div
          className="nasc-msg-bubble"
          dangerouslySetInnerHTML={{ __html: html ? fmtMsg(text) : text }}
        />
        <div className="nasc-msg-time">{time ? fmt(time) : 'Just now'}</div>
      </div>
      <div className="nasc-msg-avatar"><Icons name={who} /></div>
    </div>
  );
}

export default function Chatbot() {
  const [open, setOpen] = useState(false);
  const [messages, setMessages] = useState([]);
  const [input, setInput] = useState('');
  const [busy, setBusy] = useState(false);
  const [showForm, setShowForm] = useState(false);
  const [name, setName] = useState('');
  const [telegram, setTelegram] = useState('');
  const [init, setInit] = useState(false);
  const msgsRef = useRef(null);

  const scroll = () => {
    setTimeout(() => {
      if (msgsRef.current) msgsRef.current.scrollTop = msgsRef.current.scrollHeight;
    }, 30);
  };

  const boot = async () => {
    setMessages((m) => [...m, { role: 'bot', text: WELCOME, html: true }]);
    setInit(true);
    try {
      const res = await fetchHistory();
      if (res.success && res.history && res.history.length) {
        setMessages(res.history.map((m) => ({
          role: m.role,
          text: m.message,
          html: true,
          time: m.created_at,
        })));
      }
    } catch (e) {
      // history load is best-effort
    }
    scroll();
  };

  const toggle = () => {
    const next = !open;
    setOpen(next);
    if (next) {
      if (!init) boot();
      setTimeout(() => scroll(), 100);
    }
  };

  const send = async () => {
    const t = input.trim();
    if (!t || busy) return;
    setBusy(true);
    setInput('');
    setMessages((m) => [...m, { role: 'user', text: t }]);
    scroll();
    try {
      const res = await sendMessage(t);
      setMessages((m) => [...m, {
        role: 'bot',
        text: res.success ? res.message : (res.error || "I'm not completely sure about that. I've notified Mr. Nas's team, and someone will contact you shortly."),
        html: true,
      }]);
    } catch (e) {
      setMessages((m) => [...m, { role: 'bot', text: "Sorry, I couldn't process your message. Please try again.", html: true }]);
    }
    setBusy(false);
    scroll();
  };

  const submitContact = async () => {
    if (!name || !telegram || busy) return;
    setBusy(true);
    const last = [...messages].reverse().find((m) => m.role === 'user');
    try {
      const res = await requestHuman(name, telegram, last ? last.text : 'No previous message');
      setShowForm(false);
      setMessages((m) => [...m, {
        role: 'bot',
        text: res.success
          ? res.message || 'Our team has received your request. Mr. Nas or a team member will contact you soon.'
          : 'Sorry, there was an error submitting your request. Please try again.',
        html: true,
      }]);
    } catch (e) {
      setShowForm(false);
      setMessages((m) => [...m, { role: 'bot', text: 'Sorry, there was an error. Please try again or contact via Telegram directly.', html: true }]);
    }
    setBusy(false);
    scroll();
  };

  useEffect(() => {
    scroll();
  }, [messages]);

  return (
    <div id="nascBotWidget">
      <div className={`nasc-chat-window${open ? ' is-open' : ''}`} id="nascWin">
        <div className="nasc-chat-header">
          <div className="nasc-header-left">
            <div className="nasc-header-avatar"><img src={AVATAR} alt="" /></div>
            <div className="nasc-header-info">
              <div className="nasc-header-name">Mr. Nas</div>
              <div className="nasc-header-status">Online</div>
            </div>
          </div>
          <button className="nasc-header-btn" id="nascMin" title="Minimize" onClick={toggle}><Icons name="minus" /></button>
        </div>

        <div className="nasc-chat-messages" id="nascMsgs" ref={msgsRef}>
          {messages.length === 0 && (
            <div className="nasc-system-msg">Ask me anything about Mr. Nas and Nas Digital</div>
          )}
          {messages.map((m, i) => <Message key={i} role={m.role} text={m.text} time={m.time} html={m.html} />)}
          {busy && (
            <div className="nasc-typing">
              <div className="nasc-typing-avatar"><Icons name="bot" /></div>
              <div className="nasc-typing-dots"><span></span><span></span><span></span></div>
            </div>
          )}
          {showForm && (
            <div className="nasc-contact-form">
              <div className="nasc-cf-title">Talk with Mr. Nas</div>
              <div className="nasc-cf-sub">Leave your details and Mr. Nas or a team member will contact you.</div>
              <div className="nasc-cf-field">
                <input className="nasc-cf-input" placeholder="Your name" value={name}
                  onChange={(e) => setName(e.target.value)} autoComplete="name" />
              </div>
              <div className="nasc-cf-field">
                <input className="nasc-cf-input" placeholder="Telegram username" value={telegram}
                  onChange={(e) => setTelegram(e.target.value)} autoComplete="off" />
              </div>
              <div className="nasc-cf-actions">
                <button className="nasc-cf-btn nasc-cf-cancel" onClick={() => setShowForm(false)}>Cancel</button>
                <button className="nasc-cf-btn nasc-cf-submit" onClick={submitContact}>Send Request</button>
              </div>
            </div>
          )}
        </div>

        <div className="nasc-suggestions" id="nascSug">
          <div className="nasc-suggestions-track">
            {QUESTIONS.map((q) => (
              <button key={q} className="nasc-suggestion" onClick={() => { setInput(q); setTimeout(send, 0); }}>{q}</button>
            ))}
          </div>
        </div>

        <div className="nasc-chat-input-area">
          <input
            className="nasc-chat-input"
            type="text"
            placeholder="Type your message..."
            autoComplete="off"
            value={input}
            onChange={(e) => setInput(e.target.value)}
            onKeyDown={(e) => { if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); send(); } }}
          />
          <button className="nasc-chat-send" title="Send" disabled={!input.trim() || busy} onClick={send}><Icons name="send" /></button>
        </div>

        <div className="nasc-human-wrap">
          <button className="nasc-human-btn" onClick={() => setShowForm(true)}>
            <Icons name="human" /> Talk with Mr. Nas
          </button>
        </div>
      </div>

      <div className="nasc-btn-wrap">
        <button className={`nasc-chat-btn${open ? ' is-active' : ''}`} id="nascBtn" aria-label="Chat" onClick={toggle}>
          <span className="nasc-btn-icon nasc-btn-open"><Icons name="chat" /></span>
          <span className="nasc-btn-icon nasc-btn-close"><Icons name="close" /></span>
        </button>
      </div>
    </div>
  );
}