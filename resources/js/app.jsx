import React from 'react';
import { createRoot } from 'react-dom/client';
import Landing from './components/Landing';
import Chatbot from './components/Chatbot';
import './bootstrap';

const root = createRoot(document.getElementById('app'));

root.render(
  <React.StrictMode>
    <Landing />
    <Chatbot />
  </React.StrictMode>
);
