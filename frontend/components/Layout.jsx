import React from 'react';
import Head from 'next/head';
import Header from './Header';
import Footer from './Footer';
import '../styles/globals.css';

export default function Layout({ children }) {
  return (
    <>
      <Head>
        <title>Sonnenhof Reittherapie - Ebersbach</title>
        <meta name="description" content="Professionelle Reittherapie in Ebersbach" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
      </Head>
      
      <Header />
      <main>
        {children}
      </main>
      <Footer />
    </>
  );
}
