import React from 'react';
import { useSolicitudes } from '../hooks/useSolicitudes';

export default function ListaSolicitudes() {
    const { solicitudes, paginacion, cargando, page, setPage } = useSolicitudes(1);

    if (cargando) {
        return <div style={{ padding: '20px' }}>Cargando solicitudes desde la API...</div>;
    }

    return (
        <div style={{ padding: '20px' }}>
            <h2>Módulo de Solicitudes de Licencia</h2>

            <table border="1" cellPadding="8" cellSpacing="0" style={{ width: '100%', borderColor: '#ccc', borderCollapse: 'collapse', textAlign: 'left' }}>
                <thead style={{ backgroundColor: '#e0e0e0' }}>
                    <tr>
                        <th>ID</th>
                        <th>Estudiante</th>
                        <th>Código</th>
                        <th>Tipo Licencia</th>
                        <th>Estado</th>
                        <th>Fecha Solicitud</th>
                        <th>Fecha Resolución</th>
                        <th>Revisor</th>
                    </tr>
                </thead>
                <tbody>
                    {solicitudes.map((item) => (
                        <tr key={item.id}>
                            <td>{item.id}</td>
                            <td>{item.estudiante}</td>
                            <td>{item.codigo_estudiante}</td>
                            <td>{item.tipo_licencia}</td>
                            <td>
                                <strong>{item.estado}</strong>
                            </td>
                            <td>{item.fecha_solicitud}</td>
                            <td>{item.fecha_resolucion}</td>
                            <td>{item.revisor}</td>
                        </tr>
                    ))}
                </tbody>
            </table>

            {/* Paginador Estudiantil Sencillo */}
            <div style={{ marginTop: '15px', display: 'flex', gap: '10px', alignItems: 'center' }}>
                <button
                    disabled={page <= 1}
                    onClick={() => setPage(page - 1)}
                    style={{ padding: '5px 15px', cursor: 'pointer' }}
                >
                    Anterior
                </button>

                <span>Página {paginacion.current_page || 1} de {paginacion.last_page || 1}</span>

                <button
                    disabled={page >= (paginacion.last_page || 1)}
                    onClick={() => setPage(page + 1)}
                    style={{ padding: '5px 15px', cursor: 'pointer' }}
                >
                    Siguiente
                </button>
            </div>
        </div>
    );
}