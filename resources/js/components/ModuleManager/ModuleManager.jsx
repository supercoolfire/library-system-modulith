import React, { useState, useEffect } from 'react';
import { createRoot } from 'react-dom/client';

export default function ModuleManager() {
    const [modules, setModules] = useState({ enabled: [], disabled: [], total: 0 });
    const [validationResult, setValidationResult] = useState(null);
    const [file, setFile] = useState(null);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState(null);

    useEffect(() => {
        fetchModules();
    }, []);

    const fetchModules = async () => {
        try {
            const response = await fetch('/api/system/modules');
            const data = await response.json();
            setModules(data);
        } catch (err) {
            setError('Failed to fetch module status.');
        }
    };

    const handleFileChange = (e) => {
        setFile(e.target.files[0]);
        setValidationResult(null);
    };

    const handleUpload = async () => {
        if (!file) return;

        setLoading(true);
        const formData = new FormData();
        formData.append('module_zip', file);

        try {
            const response = await fetch('/api/system/modules/zip/validate', {
                method: 'POST',
                body: formData,
            });
            const result = await response.json();
            setValidationResult(result);
        } catch (err) {
            setValidationResult({ status: 'error', message: 'Upload failed.' });
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="container mx-auto p-6">
            <div className="flex justify-between items-center mb-6">
                <h1 className="text-3xl font-bold">Module Manager</h1>
                <a href="/" className="text-blue-500 hover:underline">&larr; Back to Home</a>
            </div>

            {error && <div className="bg-red-100 text-red-700 p-4 rounded mb-6">{error}</div>}

            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                {/* Module List Card */}
                <div className="bg-white dark:bg-gray-800 p-6 rounded shadow">
                    <h2 className="text-xl font-semibold mb-4">Installed Modules</h2>
                    <div className="mb-4">
                        <span className="font-bold">Total:</span> {modules.total} | 
                        <span className="font-bold text-green-600 ml-2">Enabled:</span> {modules.enabled} | 
                        <span className="font-bold text-gray-500 ml-2">Disabled:</span> {modules.disabled}
                    </div>
                    
                    <div className="space-y-4">
                        {modules.modules && Object.keys(modules.modules).length > 0 ? (
                            Object.values(modules.modules).map((mod) => (
                                <div key={mod.slug} className={`p-4 border rounded ${mod.enabled ? 'border-green-200 bg-green-50' : 'border-gray-200 bg-gray-50'}`}>
                                    <div className="flex justify-between items-start">
                                        <div>
                                            <h3 className="font-bold">{mod.name}</h3>
                                            <p className="text-sm text-gray-600">Type: {mod.type}</p>
                                        </div>
                                        <span className={`px-2 py-1 text-xs rounded ${mod.enabled ? 'bg-green-200 text-green-800' : 'bg-gray-200 text-gray-800'}`}>
                                            {mod.enabled ? 'Enabled' : 'Disabled'}
                                        </span>
                                    </div>
                                </div>
                            ))
                        ) : (
                            <p className="text-gray-500 italic text-center py-4">No modules found.</p>
                        )}
                    </div>
                </div>

                {/* ZIP Inspector Card */}
                <div className="bg-white dark:bg-gray-800 p-6 rounded shadow">
                    <h2 className="text-xl font-semibold mb-4">Inspect Module ZIP</h2>
                    <div className="mb-4">
                        <input 
                            type="file" 
                            accept=".zip" 
                            onChange={handleFileChange}
                            className="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                        />
                    </div>
                    
                    <button 
                        onClick={handleUpload} 
                        disabled={!file || loading}
                        className="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 disabled:opacity-50"
                    >
                        {loading ? 'Inspecting...' : 'Validate ZIP'}
                    </button>

                    {validationResult && (
                        <div className="mt-6 border-t pt-4">
                            <h3 className="font-bold mb-2">Inspection Result</h3>
                            
                            {validationResult.status === 'error' ? (
                                <div className="bg-red-50 text-red-700 p-4 rounded">
                                    ❌ {validationResult.message}
                                </div>
                            ) : (
                                <div className="space-y-3">
                                    <div className="flex items-center">
                                        <span className="mr-2">{validationResult.structure_valid ? '✅' : '❌'}</span>
                                        <span>Structure Valid</span>
                                    </div>
                                    
                                    {!validationResult.structure_valid && (
                                        <div className="text-red-600 text-sm ml-6">
                                            Missing: {validationResult.missing_folders.join(', ')}
                                        </div>
                                    )}

                                    <div>
                                        <h4 className="font-semibold mt-2">Metadata</h4>
                                        <pre className="bg-gray-100 p-2 rounded text-xs overflow-x-auto">
                                            {JSON.stringify(validationResult.metadata, null, 2)}
                                        </pre>
                                    </div>

                                    <div>
                                        <h4 className="font-semibold mt-2">Dependencies</h4>
                                        {validationResult.dependencies.length === 0 ? (
                                            <p className="text-sm text-gray-500">None declared.</p>
                                        ) : (
                                            <ul className="list-disc list-inside text-sm">
                                                {validationResult.dependencies.map(dep => (
                                                    <li key={dep.module} className={
                                                        dep.status === 'enabled' ? 'text-green-600' :
                                                        dep.status === 'disabled' ? 'text-yellow-600' : 'text-red-600'
                                                    }>
                                                        {dep.module}: {dep.status.toUpperCase()}
                                                    </li>
                                                ))}
                                            </ul>
                                        )}
                                    </div>

                                    <div className="bg-blue-50 p-4 rounded mt-4">
                                        <h4 className="font-bold text-blue-800 mb-2">Manual Installation</h4>
                                        <ol className="list-decimal list-inside text-sm text-blue-900 space-y-1">
                                            <li>Extract ZIP contents to <code>app/Modules/</code></li>
                                            <li>Run <code>php artisan migrate</code></li>
                                            <li>Run <code>php artisan test</code></li>
                                        </ol>
                                    </div>
                                </div>
                            )}
                        </div>
                    )}
                </div>
            </div>
        </div>
    );
}

if (document.getElementById('module-manager-root')) {
    const root = createRoot(document.getElementById('module-manager-root'));
    root.render(<ModuleManager />);
}
