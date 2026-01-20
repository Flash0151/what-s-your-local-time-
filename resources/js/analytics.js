/**
 * Vercel Web Analytics Integration
 * 
 * This module initializes Vercel Web Analytics tracking for the application.
 * It uses the @vercel/analytics package to track page views and custom events.
 */

import { inject } from '@vercel/analytics';

// Initialize analytics tracking
inject();
