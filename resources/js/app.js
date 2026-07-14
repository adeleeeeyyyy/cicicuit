// Database Comparison Dashboard JavaScript
document.addEventListener('DOMContentLoaded', () => {
    // 1. Navigation & Tabs
    const navButtons = document.querySelectorAll('.nav-tab');
    const sections = document.querySelectorAll('.dashboard-section');

    navButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const targetSection = btn.dataset.section;

            // Remove active states
            navButtons.forEach(b => {
                b.classList.remove('border-indigo-500', 'text-indigo-400', 'bg-indigo-950/20');
                b.classList.add('border-transparent', 'text-slate-400', 'hover:text-slate-200');
            });
            sections.forEach(s => s.classList.add('hidden'));

            // Set active state
            btn.classList.add('border-indigo-500', 'text-indigo-400', 'bg-indigo-950/20');
            btn.classList.remove('border-transparent', 'text-slate-400', 'hover:text-slate-200');
            
            const targetEl = document.getElementById(`section-${targetSection}`);
            if (targetEl) targetEl.classList.remove('hidden');
        });
    });

    // Code schema switcher tabs
    const schemaTabs = document.querySelectorAll('.schema-tab');
    const schemaViews = document.querySelectorAll('.schema-view');

    schemaTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const targetView = tab.dataset.view;

            schemaTabs.forEach(t => {
                t.classList.remove('bg-indigo-600', 'text-white');
                t.classList.add('bg-slate-800', 'text-slate-300');
            });
            schemaViews.forEach(v => v.classList.add('hidden'));

            tab.classList.remove('bg-slate-800', 'text-slate-300');
            tab.classList.add('bg-indigo-600', 'text-white');

            const targetEl = document.getElementById(`view-${targetView}`);
            if (targetEl) targetEl.classList.remove('hidden');
        });
    });

    // 2. Global State & Chart Instantiation
    let charts = {};
    const getChartConfig = (title, label, colors) => {
        return {
            type: 'bar',
            data: {
                labels: ['SQL (Relational)', 'SQL Hybrid (JSONB)', 'NoSQL (MongoDB)'],
                datasets: [{
                    label: label,
                    data: [0, 0, 0],
                    backgroundColor: colors,
                    borderColor: colors.map(c => c.replace('0.5', '1')),
                    borderWidth: 1.5,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    title: {
                        display: true,
                        text: title,
                        color: '#f8fafc',
                        font: { size: 14, weight: 'bold' }
                    }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: { color: '#94a3b8' }
                    },
                    y: {
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: {
                            color: '#94a3b8',
                            callback: value => value + ' ms'
                        },
                        title: {
                            display: true,
                            text: 'Waktu Eksekusi (ms)',
                            color: '#94a3b8'
                        }
                    }
                }
            }
        };
    };

    const colors = [
        'rgba(99, 102, 241, 0.65)',  // Indigo (SQL Relational)
        'rgba(139, 92, 246, 0.65)',  // Violet (SQL JSONB)
        'rgba(16, 185, 129, 0.65)'   // Emerald (NoSQL Mongo)
    ];

    const initCharts = () => {
        const ctxWrite = document.getElementById('writeChart');
        if (ctxWrite && window.Chart) {
            charts.write = new Chart(ctxWrite, getChartConfig('Seeding & Penulisan Data', 'Waktu Tulis (ms)', colors));
        }

        const ctxSimple = document.getElementById('simpleReadChart');
        if (ctxSimple && window.Chart) {
            charts.simpleRead = new Chart(ctxSimple, getChartConfig('Kueri Sederhana (Range Harga)', 'Waktu Baca (ms)', colors));
        }

        const ctxJoin = document.getElementById('joinReadChart');
        if (ctxJoin && window.Chart) {
            charts.joinRead = new Chart(ctxJoin, getChartConfig('Relasional JOIN vs Eager Loading', 'Waktu Baca (ms)', colors));
        }

        const ctxNested = document.getElementById('nestedReadChart');
        if (ctxNested && window.Chart) {
            charts.nestedRead = new Chart(ctxNested, getChartConfig('Kueri Atribut Dinamis (JSONB vs Document)', 'Waktu Baca (ms)', colors));
        }

        const ctxAgg = document.getElementById('aggChart');
        if (ctxAgg && window.Chart) {
            charts.aggregate = new Chart(ctxAgg, getChartConfig('Kueri Agregasi Kompleks (AVG Review)', 'Waktu Eksekusi (ms)', colors));
        }
    };

    // Delay initialization just in case Chart.js CDN is loading
    setTimeout(initCharts, 200);

    // 3. UI Helpers
    const showNotification = (message, type = 'success') => {
        const toast = document.createElement('div');
        toast.className = `fixed bottom-5 right-5 px-5 py-3 rounded-lg border shadow-xl flex items-center gap-3 transition-all duration-300 transform translate-y-10 opacity-0 z-50 ${
            type === 'success' 
                ? 'bg-emerald-950/90 text-emerald-300 border-emerald-500/50' 
                : 'bg-rose-950/90 text-rose-300 border-rose-500/50'
        }`;
        
        const icon = type === 'success' 
            ? '<svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>'
            : '<svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>';
            
        toast.innerHTML = `${icon} <span>${message}</span>`;
        document.body.appendChild(toast);

        // Slide in
        setTimeout(() => {
            toast.classList.remove('translate-y-10', 'opacity-0');
        }, 10);

        // Slide out & remove
        setTimeout(() => {
            toast.classList.add('translate-y-10', 'opacity-0');
            setTimeout(() => toast.remove(), 300);
        }, 3500);
    };

    const updateDBStats = () => {
        fetch('/api/db-comparison/stats')
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Update stats in UI
                    document.getElementById('stat-sql-cat').innerText = data.sql_relational.categories;
                    document.getElementById('stat-sql-prod').innerText = data.sql_relational.products;
                    document.getElementById('stat-sql-attr').innerText = data.sql_relational.attributes;
                    document.getElementById('stat-sql-rev').innerText = data.sql_relational.reviews;

                    document.getElementById('stat-jsonb-prod').innerText = data.sql_jsonb.products;
                    document.getElementById('stat-mongo-prod').innerText = data.nosql_mongo.products;
                }
            })
            .catch(err => console.error('Failed to load DB stats', err));
    };

    updateDBStats();

    // 4. Seeding & Write Benchmark Action
    const seedForm = document.getElementById('seed-form');
    const seedBtn = document.getElementById('seed-submit-btn');
    const seedSpinner = document.getElementById('seed-spinner');

    if (seedForm) {
        seedForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const count = document.getElementById('seed-count').value;
            
            // Disable button, show loading
            seedBtn.disabled = true;
            seedSpinner.classList.remove('hidden');

            fetch('/api/db-comparison/seed', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ count })
            })
            .then(res => res.json())
            .then(data => {
                seedBtn.disabled = false;
                seedSpinner.classList.add('hidden');

                if (data.success) {
                    showNotification(`Seeding berhasil! Menyisipkan ${data.count} produk.`);
                    updateDBStats();

                    // Update Write Chart
                    if (charts.write) {
                        const times = [
                            data.benchmarks.sql_relational,
                            data.benchmarks.sql_jsonb,
                            data.benchmarks.nosql_mongo
                        ];
                        charts.write.data.datasets[0].data = times;
                        charts.write.update();

                        // Write explanation cards updates
                        document.getElementById('write-rel-time').innerText = times[0] + ' ms';
                        document.getElementById('write-jsonb-time').innerText = times[1] + ' ms';
                        document.getElementById('write-mongo-time').innerText = times[2] + ' ms';
                    }
                } else {
                    showNotification(data.message || 'Seeding gagal', 'error');
                }
            })
            .catch(err => {
                seedBtn.disabled = false;
                seedSpinner.classList.add('hidden');
                showNotification('Gagal menghubungkan ke server.', 'error');
                console.error(err);
            });
        });
    }

    // 5. Query Read Benchmarking
    const runReadBtn = document.getElementById('run-read-benchmark');
    const readSpinner = document.getElementById('read-spinner');

    if (runReadBtn) {
        runReadBtn.addEventListener('click', () => {
            runReadBtn.disabled = true;
            readSpinner.classList.remove('hidden');

            fetch('/api/db-comparison/benchmark/read')
            .then(res => res.json())
            .then(data => {
                runReadBtn.disabled = false;
                readSpinner.classList.add('hidden');

                if (data.success) {
                    showNotification('Benchmark baca selesai!');

                    // Update Simple Query Chart
                    if (charts.simpleRead) {
                        charts.simpleRead.data.datasets[0].data = [
                            data.simple_query.sql_relational,
                            data.simple_query.sql_jsonb,
                            data.simple_query.nosql_mongo
                        ];
                        charts.simpleRead.update();
                        
                        document.getElementById('read-simple-rel').innerText = data.simple_query.sql_relational + ' ms';
                        document.getElementById('read-simple-jsonb').innerText = data.simple_query.sql_jsonb + ' ms';
                        document.getElementById('read-simple-mongo').innerText = data.simple_query.nosql_mongo + ' ms';
                    }

                    // Update Join Query Chart
                    if (charts.joinRead) {
                        charts.joinRead.data.datasets[0].data = [
                            data.join_query.sql_relational,
                            data.join_query.sql_jsonb,
                            data.join_query.nosql_mongo
                        ];
                        charts.joinRead.update();

                        document.getElementById('read-join-rel').innerText = data.join_query.sql_relational + ' ms';
                        document.getElementById('read-join-jsonb').innerText = data.join_query.sql_jsonb + ' ms';
                        document.getElementById('read-join-mongo').innerText = data.join_query.nosql_mongo + ' ms';
                    }

                    // Update Nested Query Chart
                    if (charts.nestedRead) {
                        charts.nestedRead.data.datasets[0].data = [
                            data.nested_spec_query.sql_relational,
                            data.nested_spec_query.sql_jsonb,
                            data.nested_spec_query.nosql_mongo
                        ];
                        charts.nestedRead.update();

                        document.getElementById('read-nested-rel').innerText = data.nested_spec_query.sql_relational + ' ms';
                        document.getElementById('read-nested-jsonb').innerText = data.nested_spec_query.sql_jsonb + ' ms';
                        document.getElementById('read-nested-mongo').innerText = data.nested_spec_query.nosql_mongo + ' ms';
                    }
                } else {
                    showNotification('Benchmark baca gagal', 'error');
                }
            })
            .catch(err => {
                runReadBtn.disabled = false;
                readSpinner.classList.add('hidden');
                showNotification('Gagal menghubungkan ke server.', 'error');
                console.error(err);
            });
        });
    }

    // 6. Aggregation Benchmarking
    const runAggBtn = document.getElementById('run-agg-benchmark');
    const aggSpinner = document.getElementById('agg-spinner');

    if (runAggBtn) {
        runAggBtn.addEventListener('click', () => {
            runAggBtn.disabled = true;
            aggSpinner.classList.remove('hidden');

            fetch('/api/db-comparison/benchmark/aggregate')
            .then(res => res.json())
            .then(data => {
                runAggBtn.disabled = false;
                aggSpinner.classList.add('hidden');

                if (data.success) {
                    showNotification('Benchmark agregasi selesai!');

                    // Update Chart
                    if (charts.aggregate) {
                        charts.aggregate.data.datasets[0].data = [
                            data.sql_relational.time,
                            data.sql_jsonb.time,
                            data.nosql_mongo.time
                        ];
                        charts.aggregate.update();

                        document.getElementById('agg-rel').innerText = data.sql_relational.time + ' ms';
                        document.getElementById('agg-jsonb').innerText = data.sql_jsonb.time + ' ms';
                        document.getElementById('agg-mongo').innerText = data.nosql_mongo.time + ' ms';
                    }

                    // Render Result Table
                    const resultTableBody = document.getElementById('agg-results-table');
                    if (resultTableBody) {
                        resultTableBody.innerHTML = '';
                        
                        // Map results to display side-by-side or combined
                        const relData = data.sql_relational.data;
                        relData.forEach(row => {
                            // Find corresponding mongo item
                            const mongoItem = data.nosql_mongo.data.find(m => m.category === row.category) || { avg_rating: '-', product_count: '-' };
                            
                            const tr = document.createElement('tr');
                            tr.className = 'border-b border-slate-800 text-slate-300 text-sm hover:bg-slate-800/30';
                            tr.innerHTML = `
                                <td class="py-3 px-4 font-medium text-white">${row.category}</td>
                                <td class="py-3 px-4 text-indigo-400 font-mono text-center">${parseFloat(row.avg_rating).toFixed(2)} (${row.product_count} prod)</td>
                                <td class="py-3 px-4 text-emerald-400 font-mono text-center">${parseFloat(mongoItem.avg_rating).toFixed(2)} (${mongoItem.product_count} prod)</td>
                            `;
                            resultTableBody.appendChild(tr);
                        });
                    }
                } else {
                    showNotification('Benchmark agregasi gagal', 'error');
                }
            })
            .catch(err => {
                runAggBtn.disabled = false;
                aggSpinner.classList.add('hidden');
                showNotification('Gagal menghubungkan ke server.', 'error');
                console.error(err);
            });
        });
    }

    // 7. Postgres ACID Transaction Sandbox
    const runTxBtn = document.getElementById('run-tx-btn');
    const failToggle = document.getElementById('tx-trigger-fail');
    const txConsole = document.getElementById('tx-console');
    
    if (runTxBtn) {
        runTxBtn.addEventListener('click', () => {
            const triggerFail = failToggle.checked;
            runTxBtn.disabled = true;
            txConsole.innerHTML = ''; // clear console
            
            // Print starter log
            printConsoleLine('LOG: Mengirim permintaan eksekusi transaksi ke backend...', 'info');

            fetch('/api/db-comparison/exclusive/postgres-transaction', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ trigger_error: triggerFail })
            })
            .then(res => res.json())
            .then(data => {
                runTxBtn.disabled = false;
                if (data.success) {
                    // Print logs line-by-line with dynamic delay to simulate engine outputs
                    let currentLine = 0;
                    const printNextLine = () => {
                        if (currentLine < data.log.length) {
                            const line = data.log[currentLine];
                            let type = 'success';
                            if (line.includes('ERROR') || line.includes('BATAL')) {
                                type = 'error';
                            } else if (line.includes('Memulai') || line.includes('mencoba')) {
                                type = 'warning';
                            }
                            printConsoleLine(line, type);
                            currentLine++;
                            setTimeout(printNextLine, 400); // 400ms delay per line
                        } else {
                            // Finish, print summary stats
                            printConsoleLine('\n--- RINGKASAN STATUS ACID POSTGRES ---', 'header');
                            printConsoleLine(`Status: Transaksi selesai dengan status [${data.status.toUpperCase()}]`, data.status === 'committed' ? 'success' : 'error');
                            printConsoleLine(`Jumlah Produk Bertambah: ${data.stats.product_added} (Sebelum: ${data.stats.products_before} -> Sesudah: ${data.stats.products_after})`, 'info');
                            printConsoleLine(`Jumlah Review Bertambah: ${data.stats.review_added} (Sebelum: ${data.stats.reviews_before} -> Sesudah: ${data.stats.reviews_after})`, 'info');
                            printConsoleLine('--- SELESAI ---\n', 'header');
                            updateDBStats();
                        }
                    };
                    
                    printNextLine();
                } else {
                    printConsoleLine('LOG ERROR: Gagal mengeksekusi request transaksi: ' + data.message, 'error');
                }
            })
            .catch(err => {
                runTxBtn.disabled = false;
                printConsoleLine('LOG ERROR: Terjadi gangguan jaringan.', 'error');
                console.error(err);
            });
        });
    }

    const printConsoleLine = (text, type = 'info') => {
        if (!txConsole) return;
        const div = document.createElement('div');
        div.className = 'font-mono text-xs leading-relaxed py-0.5 border-l-2 pl-2 ';
        
        switch (type) {
            case 'success':
                div.className += 'text-emerald-400 border-emerald-500 bg-emerald-950/20';
                break;
            case 'error':
                div.className += 'text-rose-400 border-rose-500 bg-rose-950/20';
                break;
            case 'warning':
                div.className += 'text-amber-400 border-amber-500 bg-amber-950/20';
                break;
            case 'header':
                div.className += 'text-indigo-300 border-indigo-500 font-bold';
                break;
            default:
                div.className += 'text-slate-400 border-slate-600';
        }
        
        div.innerText = text;
        txConsole.appendChild(div);
        txConsole.scrollTop = txConsole.scrollHeight; // Auto scroll
    };

    // 8. MongoDB Schema-less Dynamic Builder
    const fieldContainer = document.getElementById('mongo-fields-container');
    const addFieldBtn = document.getElementById('mongo-add-field');
    const mongoSaveBtn = document.getElementById('mongo-save-doc');
    const mongoConsole = document.getElementById('mongo-stored-json');

    if (addFieldBtn && fieldContainer) {
        addFieldBtn.addEventListener('click', () => {
            const row = document.createElement('div');
            row.className = 'flex items-center gap-3 dynamic-field-row mb-3';
            row.innerHTML = `
                <input type="text" placeholder="Nama Key (e.g. storage, ram)" class="bg-slate-900 border border-slate-800 rounded-lg px-3 py-2 text-slate-200 text-sm flex-1 font-mono focus:border-emerald-500 focus:outline-none">
                <input type="text" placeholder="Nilai (e.g. 512 GB, 16 GB)" class="bg-slate-900 border border-slate-800 rounded-lg px-3 py-2 text-slate-200 text-sm flex-1 focus:border-emerald-500 focus:outline-none">
                <button type="button" class="mongo-remove-field bg-slate-800 hover:bg-rose-950 text-slate-400 hover:text-rose-400 border border-slate-700 hover:border-rose-900/50 p-2 rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
            `;
            
            // Remove row action
            row.querySelector('.mongo-remove-field').addEventListener('click', () => {
                row.remove();
            });

            fieldContainer.appendChild(row);
        });
    }

    if (mongoSaveBtn) {
        mongoSaveBtn.addEventListener('click', () => {
            const title = document.getElementById('mongo-doc-title').value;
            const price = parseFloat(document.getElementById('mongo-doc-price').value) || 0;
            const category = document.getElementById('mongo-doc-category').value;
            
            // Collect dynamic attributes
            const attributes = {};
            const rows = document.querySelectorAll('.dynamic-field-row');
            rows.forEach(row => {
                const inputs = row.querySelectorAll('input');
                const key = inputs[0].value.trim();
                const value = inputs[1].value.trim();
                if (key !== '') {
                    attributes[key] = value;
                }
            });

            const documentData = {
                title,
                price,
                category_name: category,
                attributes,
                reviews: [
                    {
                        reviewer_name: "Sistem Sandbox",
                        rating: 5,
                        comment: "Produk dinamis ini disimpan sukses tanpa migrasi tabel SQL!",
                        created_at: new Date().toISOString()
                    }
                ]
            };

            mongoSaveBtn.disabled = true;
            if (mongoConsole) mongoConsole.innerText = 'Menyimpan dokumen...';

            fetch('/api/db-comparison/exclusive/mongo-flexibility', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ document: documentData })
            })
            .then(res => res.json())
            .then(data => {
                mongoSaveBtn.disabled = false;
                if (data.success) {
                    showNotification(data.message);
                    if (mongoConsole) {
                        mongoConsole.innerText = JSON.stringify(data.stored_document, null, 4);
                    }
                    updateDBStats();
                } else {
                    showNotification(data.message || 'Gagal menyimpan dokumen', 'error');
                    if (mongoConsole) mongoConsole.innerText = 'Gagal menyimpan: ' + data.message;
                }
            })
            .catch(err => {
                mongoSaveBtn.disabled = false;
                showNotification('Gagal menghubungkan ke server.', 'error');
                if (mongoConsole) mongoConsole.innerText = 'Gagal menghubungkan ke server.';
                console.error(err);
            });
        });
    }
});
