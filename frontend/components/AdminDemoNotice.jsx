import React from 'react';
import Link from 'next/link';

export default function AdminDemoNotice() {
  return (
    <div style={{ maxWidth: '720px', margin: '80px auto', padding: '24px' }}>
      <h1>Admin ist im Demo-Modus deaktiviert</h1>
      <p>
        Diese Version ist bewusst statisch erstellt, damit sie ohne Backend und Datenbank
        praesentiert werden kann.
      </p>
      <p>
        Die oeffentliche Website funktioniert als Demo unveraendert. Der Admin-Bereich ist nur
        in der vollstaendigen Backend-Version verfuegbar.
      </p>
      <p>
        <Link href="/">Zurueck zur Startseite</Link>
      </p>
    </div>
  );
}