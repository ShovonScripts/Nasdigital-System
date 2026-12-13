let sessionId = localStorage.getItem('nasc_chat_session') || '';

export function getSessionId() {
  if (!sessionId) {
    const bytes = new Uint8Array(32);
    crypto.getRandomValues(bytes);
    sessionId = Array.from(bytes, (b) => b.toString(16).padStart(2, '0')).join('');
    localStorage.setItem('nasc_chat_session', sessionId);
  }
  return sessionId;
}

function context() {
  return {
    session_id: getSessionId(),
    current_page: window.location.href,
    page_title: document.title,
    screen_resolution: `${window.screen.width}x${window.screen.height}`,
  };
}

async function request(path, body) {
  const res = await fetch(path, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(body),
  });
  return res.json();
}

export async function sendMessage(message, name = 'Anonymous') {
  return request('/api/chat', { ...context(), message, name });
}

export async function fetchHistory() {
  return request('/api/history', context());
}

export async function requestHuman(caller_name, contact_info, contact_platform, latest_message = '') {
  return request('/api/human', { ...context(), caller_name, contact_info, contact_platform, latest_message });
}

export function trackVisit() {
  const img = new Image();
  img.src = `/api/visits?res=${window.screen.width}x${window.screen.height}`;
}

export async function fetchSiteContent() {
  const res = await fetch('/api/site-content');
  return res.json();
}

export function visitCount() {
  const key = 'nas_visit_v6';
  const count = parseInt(localStorage.getItem(key) || '0', 10) + 1;
  localStorage.setItem(key, String(count));
  return count;
}
