importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-app.js');
importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-messaging.js');
importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-auth.js');

firebase.initializeApp({
    apiKey: "AIzaSyA0Qd4CfjLxPqKzox7WWwiSQhkEXiNQ7kA",
    authDomain: "irq-cosmo.firebaseapp.com",
    projectId: "irq-cosmo",
    storageBucket: "irq-cosmo.firebasestorage.app",
    messagingSenderId: "891958953240",
    appId: "1:891958953240:android:ad7ff642ed9cd58fcb0a6d",
    measurementId: "G-DTDZDYVN30"
});

const messaging = firebase.messaging();
messaging.setBackgroundMessageHandler(function(payload) {
    return self.registration.showNotification(payload.data.title, {
        body: payload.data.body || '',
        icon: payload.data.icon || ''
    });
});