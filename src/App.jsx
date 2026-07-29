import React, { useState } from 'react';
import ListaSolicitudes from './Components/features/solicitud/components/ListaSolicitudes';
import ListaTiposLicencia from './Components/features/tipoLicencia/components/ListaTiposLicencia';
import ListaJustificativos from './Components/features/justificativo/components/ListaJustificativos';
import ListaHistorial from './Components/features/historial/components/ListaHistorial';

export default function App() {
    const [seccion, setSeccion] = useState('solicitudes');

    return (
        <div style={{ fontFamily: 'Arial, sans-serif' }}>
            <header style={{ backgroundColor: '#333', color: '#fff', padding: '15px', textAlign: 'center' }}>
                <h1>Plataforma de Gestión de Licencias</h1>
                <nav style={{ marginTop: '10px' }}>
                    <button onClick={() => setSeccion('solicitudes')} style={{ padding: '8px 15px', marginRight: '5px', cursor: 'pointer' }}>Solicitudes</button>
                    <button onClick={() => setSeccion('tipos')} style={{ padding: '8px 15px', marginRight: '5px', cursor: 'pointer' }}>Tipos de Licencia</button>
                    <button onClick={() => setSeccion('justificativos')} style={{ padding: '8px 15px', marginRight: '5px', cursor: 'pointer' }}>Justificativos</button>
                    <button onClick={() => setSeccion('historial')} style={{ padding: '8px 15px', cursor: 'pointer' }}>Historial</button>
                </nav>
            </header>

            <main style={{ maxWidth: '1100px', margin: '20px auto', backgroundColor: '#fff', border: '1px solid #ccc' }}>
                {seccion === 'solicitudes' && <ListaSolicitudes />}
                {seccion === 'tipos' && <ListaTiposLicencia />}
                {seccion === 'justificativos' && <ListaJustificativos />}
                {seccion === 'historial' && <ListaHistorial />}
            </main>
        </div>
    );
}