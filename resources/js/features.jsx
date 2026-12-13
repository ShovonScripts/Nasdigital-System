import React from 'react';
import { createRoot } from 'react-dom/client';
import Features from './components/Features';
import Chatbot from './components/Chatbot';

import '../css/features.css';
import '../css/feature-cards.css';

const root = createRoot(document.getElementById('features'));

root.render(
  <React.StrictMode>
    <Features />
    <Chatbot />
  </React.StrictMode>
);