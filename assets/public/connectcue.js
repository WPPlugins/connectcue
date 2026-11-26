(() => {
  'use strict';

  const config = window.ConnectCueConfig;
  const root = document.getElementById('connectcue-notification');

  if (!config || !root) {
    return;
  }

  const title = root.querySelector('.connectcue__title');
  const message = root.querySelector('.connectcue__message');
  const retry = root.querySelector('.connectcue__retry');
  const closeButton = root.querySelector('.connectcue__close');

  let currentStatus = null;
  let dismissed = false;
  let hideTimer = 0;
  let healthTimer = 0;
  let countdownTimer = 0;
  let nextCheckAt = 0;
  let requestInFlight = false;

  const log = (...args) => {
    if (config.debug && window.console) {
      console.info('[ConnectCue]', ...args);
    }
  };

  const clearTimer = (timer) => {
    if (timer) {
      window.clearTimeout(timer);
    }
  };

  const hide = () => {
    root.classList.add('connectcue--hidden');
    window.setTimeout(() => {
      if (root.classList.contains('connectcue--hidden')) {
        root.hidden = true;
      }
    }, 260);
  };

  const shouldShow = (status) => {
    if (status === 'online') {
      return Boolean(config.showOnline);
    }
    if (status === 'offline') {
      return Boolean(config.showOffline);
    }
    return true;
  };

  const stopCountdown = () => {
    clearTimer(countdownTimer);
    countdownTimer = 0;
    retry.hidden = true;
  };

  const formatRetry = (seconds) => {
    const template = String(config.retryText || 'Checking again in %s seconds');
    return template.includes('%s') ? template.replace('%s', String(seconds)) : `${template} ${seconds}`;
  };

  const updateCountdown = () => {
    if (currentStatus !== 'offline' || !config.healthCheckEnabled || !nextCheckAt) {
      stopCountdown();
      return;
    }

    const seconds = Math.max(0, Math.ceil((nextCheckAt - Date.now()) / 1000));
    retry.textContent = formatRetry(seconds);
    retry.hidden = false;
    countdownTimer = window.setTimeout(updateCountdown, 1000);
  };

  const showStatus = (status, options = {}) => {
    const statusChanged = status !== currentStatus;
    currentStatus = status;

    if (!statusChanged && options.silentIfUnchanged && !options.force) {
      return;
    }

    if (statusChanged) {
      dismissed = false;
    }

    root.dataset.status = status;
    const copy = config.messages?.[status] || config.messages?.checking || { title: '', message: '' };
    title.textContent = copy.title || '';
    message.textContent = copy.message || '';

    clearTimer(hideTimer);
    hideTimer = 0;

    if (!shouldShow(status) || (dismissed && !options.force)) {
      hide();
      return;
    }

    root.hidden = false;
    window.requestAnimationFrame(() => root.classList.remove('connectcue--hidden'));

    if (status === 'offline' && config.healthCheckEnabled) {
      updateCountdown();
    } else {
      stopCountdown();
    }

    const autoHide = status === 'online' ? Number(config.onlineAutoHide) : status === 'offline' ? Number(config.offlineAutoHide) : 0;
    if (autoHide > 0) {
      hideTimer = window.setTimeout(hide, autoHide);
    }

    log('Status:', status);
  };

  const scheduleHealthCheck = () => {
    if (!config.healthCheckEnabled) {
      return;
    }

    clearTimer(healthTimer);
    const interval = Math.max(15000, Number(config.healthCheckInterval) || 60000);
    nextCheckAt = Date.now() + interval;
    healthTimer = window.setTimeout(() => verifyConnection(false), interval);

    if (currentStatus === 'offline') {
      updateCountdown();
    }
  };

  const verifyConnection = async (showChecking = false) => {
    if (!config.healthCheckEnabled || requestInFlight) {
      return;
    }

    if (!navigator.onLine) {
      showStatus('offline', { silentIfUnchanged: !showChecking });
      scheduleHealthCheck();
      return;
    }

    requestInFlight = true;
    if (showChecking) {
      showStatus('checking', { force: true });
    }

    const controller = new AbortController();
    const timeout = window.setTimeout(() => controller.abort(), Math.max(2000, Number(config.healthCheckTimeout) || 5000));

    try {
      const separator = String(config.healthCheckUrl).includes('?') ? '&' : '?';
      const response = await window.fetch(`${config.healthCheckUrl}${separator}connectcue_ts=${Date.now()}`, {
        method: 'GET',
        cache: 'no-store',
        credentials: 'same-origin',
        headers: { Accept: 'application/json,text/plain,*/*' },
        signal: controller.signal,
      });
      showStatus(response.ok ? 'online' : 'offline', { silentIfUnchanged: !showChecking });
    } catch (error) {
      log('Health check failed:', error?.message || error);
      showStatus('offline', { silentIfUnchanged: !showChecking });
    } finally {
      window.clearTimeout(timeout);
      requestInFlight = false;
      scheduleHealthCheck();
    }
  };

  closeButton?.addEventListener('click', () => {
    dismissed = true;
    hide();
  });

  window.addEventListener('offline', () => {
    showStatus('offline');
    scheduleHealthCheck();
  });

  window.addEventListener('online', () => {
    if (config.healthCheckEnabled) {
      verifyConnection(true);
    } else {
      showStatus('online');
    }
  });

  document.addEventListener('visibilitychange', () => {
    if (!document.hidden && config.healthCheckEnabled) {
      verifyConnection(false);
    }
  });

  const initialStatus = navigator.onLine ? 'online' : 'offline';
  currentStatus = initialStatus;

  if (config.showOnLoad) {
    if (config.healthCheckEnabled && navigator.onLine) {
      showStatus('checking', { force: true });
      verifyConnection(false);
    } else {
      showStatus(initialStatus, { force: true });
      scheduleHealthCheck();
    }
  } else {
    root.hidden = true;
    scheduleHealthCheck();
  }
})();
