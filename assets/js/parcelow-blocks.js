/**
 * Parcelow Blocks Integration for WooCommerce Checkout Blocks
 * Uses React to display payment method with simulation data, CPF field, and installment modal
 */
console.log('[PARCELOW JS] Script loaded');

// Global CPF variable
window.parcelowCheckoutCPF = '';

// Format CPF/CNPJ with mask
function formatCPFCNPJ(value) {
    var digits = value.replace(/\D/g, '');
    if (digits.length <= 11) {
        if (digits.length > 9) return digits.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4');
        if (digits.length > 6) return digits.replace(/(\d{3})(\d{3})(\d{1,3})/, '$1.$2.$3');
        if (digits.length > 3) return digits.replace(/(\d{3})(\d{1,3})/, '$1.$2');
        return digits;
    } else {
        if (digits.length > 12) return digits.replace(/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/, '$1.$2.$3/$4-$5');
        if (digits.length > 8) return digits.replace(/(\d{2})(\d{3})(\d{3})(\d{1,4})/, '$1.$2.$3/$4');
        if (digits.length > 5) return digits.replace(/(\d{2})(\d{3})(\d{1,3})/, '$1.$2.$3');
        if (digits.length > 2) return digits.replace(/(\d{2})(\d{1,3})/, '$1.$2');
        return digits;
    }
}

// Save CPF via AJAX (for backup/fallback)
function saveCPFToServer(cpf) {
    if (!cpf || cpf.length < 11) return;

    window.parcelowCheckoutCPF = cpf;

    // Save to localStorage for persistence
    try { localStorage.setItem('parcelow_cpf', cpf); } catch(e) {}

    // Use nonce from wcSettings
    var nonce = '';
    if (window.wc && wc.wcSettings && wc.wcSettings.getSetting) {
        var settings = wc.wcSettings.getSetting('parcelow_data');
        nonce = settings ? settings.nonce : '';
    }
    if (!nonce && window.parcelowBlocksConfig) {
        nonce = window.parcelowBlocksConfig.nonce || '';
    }

    // Save via AJAX
    if (window.parcelowBlocksConfig && window.parcelowBlocksConfig.ajaxUrl) {
        var fd = new FormData();
        fd.append('action', 'parcelow_save_checkout_cpf');
        fd.append('cpf', cpf);
        fd.append('nonce', nonce);

        fetch(window.parcelowBlocksConfig.ajaxUrl, {
            method: 'POST',
            body: fd
        })
        .then(function(response) { return response.json(); })
        .then(function(data) {
            console.log('[PARCELOW] AJAX CPF saved:', data);
        })
        .catch(function(error) {
            console.log('[PARCELOW] AJAX error:', error);
        });
    }

    console.log('[PARCELOW] CPF value stored for checkout:', cpf);
}

// Expose CPF for WooCommerce Blocks checkout extensions
// This function can be called by the checkout to get the CPF value
window.parcelowGetCheckoutExtensionData = function() {
    return {
        parcelow: {
            cpf: window.parcelowCheckoutCPF || localStorage.getItem('parcelow_cpf') || ''
        }
    };
};

// WooCommerce Blocks Payment Method Registration
(function () {
    var e = window.wc.wcBlocksRegistry;
    if (!e) {
        console.log('[PARCELOW JS] wc.wcBlocksRegistry not found');
        return;
    }

    var n = wc.wcSettings.getSetting('parcelow_data');
    if (!n) {
        console.log('[PARCELOW JS] parcelow_data not found');
        n = { id: 'parcelow', title: 'Parcelow', supports: ['products'] };
    }

    console.log('[PARCELOW JS] Registering parcelow payment method:', n);

    function formatCurrency(value) {
        if (!value) return 'R$ 0,00';
        return 'R$ ' + parseFloat(value).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    var api = window.wp.element;
    if (!api) {
        console.log('[PARCELOW JS] wp.element not found');
        return;
    }

    var useState = api.useState;
    var useEffect = api.useEffect;
    var React = window.React;

    function getSimulateHtml(data) {
        var html = '';
        html += '<div style="padding:15px;background:#f8f9fa;border-radius:5px;margin-bottom:15px;">';

        html += '<p style="font-size:16px;margin-bottom:10px;">';
        html += 'À vista ou parcelado. <strong>Parcelow</strong> é sua melhor escolha:';
        html += '</p>';

        if (data.dolar) {
            html += '<p style="margin-bottom:5px;">Cotação do dólar: <strong>' + formatCurrency(data.dolar) + '</strong></p>';
        }

        if (data.pix && data.pix.amount) {
            html += '<p style="margin-bottom:5px;color:#28a745;font-weight:bold;">';
            html += 'PIX à vista: <strong>' + formatCurrency(data.pix.amount) + '</strong>';
            html += '</p>';
        }

        if (data.creditcard && data.creditcard.installments && data.creditcard.installments.length > 0) {
            var last = data.creditcard.installments[data.creditcard.installments.length - 1];
            html += '<p style="margin-bottom:10px;">';
            html += 'Ou <strong>' + last.installment + 'x</strong> de <strong>' + formatCurrency(last.monthly) + '</strong>';
            html += '</p>';

            // Link to open installment modal
            html += '<a href="#parcelow-installments" onclick="document.getElementById(\'parcelow-installments-modal\').style.display=\'block\';return false;" ';
            html += 'style="color:#0a7bf5;font-weight:500;text-decoration:underline;cursor:pointer;">Ver parcelas</a>';

            // Installment modal
            html += '<div id="parcelow-installments-modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:9999;">';
            html += '<div style="max-width:500px;margin:50px auto;background:#fff;border-radius:5px;padding:20px;">';
            html += '<h3 style="margin-top:0;margin-bottom:15px;">Parcelow - Pague em reais</h3>';
            html += '<button onclick="document.getElementById(\'parcelow-installments-modal\').style.display=\'none\'" style="float:right;border:none;background:none;font-size:24px;cursor:pointer;line-height:1;">×</button>';
            html += '<table style="width:100%;border-collapse:collapse;">';
            html += '<thead><tr style="border-bottom:1px solid #ddd;"><th style="text-align:left;padding:8px;">Parcelas</th><th style="text-align:right;padding:8px;">Valor</th><th style="text-align:right;padding:8px;">Total</th></tr></thead>';
            html += '<tbody>';
            for (var i = 0; i < data.creditcard.installments.length; i++) {
                var inst = data.creditcard.installments[i];
                html += '<tr style="border-bottom:1px solid #eee;">';
                html += '<td style="padding:8px;">' + inst.installment + 'x</td>';
                html += '<td style="text-align:right;padding:8px;">' + formatCurrency(inst.monthly) + '</td>';
                html += '<td style="text-align:right;padding:8px;">' + formatCurrency(inst.total) + '</td>';
                html += '</tr>';
            }
            html += '</tbody></table></div></div>';
        }

        html += '</div>';
        return html;
    }

    // CPF Field Component
    function CPFField() {
        var cpfState = useState ? useState('') : ['', function(){}];
        var cpfValue = cpfState[0];
        var setCPFValue = cpfState[1];

        useEffect(function() {
            // Load saved CPF from localStorage
            try {
                var saved = localStorage.getItem('parcelow_cpf');
                if (saved) {
                    setCPFValue(saved);
                    window.parcelowCheckoutCPF = saved;
                }
            } catch(e) {}
        }, []);

        function handleCPFChange(e) {
            var original = e.target.value;
            var formatted = formatCPFCNPJ(original);
            setCPFValue(formatted);
            window.parcelowCheckoutCPF = formatted;

            // Try to save to WC Blocks checkout data store
            tryToSaveCPFToBlocksCheckout(formatted);

            // Save via AJAX when has 11+ digits
            if (formatted.replace(/\D/g, '').length >= 11) {
                saveCPFToServer(formatted);
            }
        }

        function handleCPFBlur(e) {
            var formatted = formatCPFCNPJ(e.target.value);
            setCPFValue(formatted);
            window.parcelowCheckoutCPF = formatted;

            // Try to save to WC Blocks checkout data store
            tryToSaveCPFToBlocksCheckout(formatted);

            if (formatted.replace(/\D/g, '').length >= 11) {
                saveCPFToServer(formatted);
            }
        }

        // Try to save CPF to WooCommerce Blocks checkout data store
        function tryToSaveCPFToBlocksCheckout(cpf) {
            if (!cpf || cpf.replace(/\D/g, '').length < 11) return;

            // Use wp.data to update checkout field
            if (window.wp && window.wp.data && window.wp.data.dispatch) {
                try {
                    var checkoutDispatch = window.wp.data.dispatch('wc/store/checkout');
                    if (checkoutDispatch && typeof checkoutDispatch.setExtensionData === 'function') {
                        checkoutDispatch.setExtensionData('parcelow', 'cpf', cpf);
                        console.log('[PARCELOW] Saved CPF to WC Blocks extension data:', cpf);
                    }
                } catch(e) {
                    console.log('[PARCELOW] Could not use wp.data:', e.message);
                }
            }
        }

        return React.createElement('div', {
            style: { marginTop: '15px', padding: '15px', background: '#fff', borderRadius: '5px', border: '1px solid #e0e0e0' }
        },
            React.createElement('label', {
                style: { display: 'block', fontWeight: 'bold', marginBottom: '8px', color: '#333' }
            }, 'CPF ou CNPJ ', React.createElement('span', { style: { color: 'red' } }, '*')),
            React.createElement('input', {
                type: 'text',
                value: cpfValue,
                onChange: handleCPFChange,
                onBlur: handleCPFBlur,
                placeholder: '000.000.000-00 ou 00.000.000/0000-00',
                maxLength: '18',
                style: { width: '100%', padding: '12px', border: '1px solid #ccc', borderRadius: '4px', fontSize: '14px', boxSizing: 'border-box' }
            }),
            React.createElement('p', {
                style: { fontSize: '12px', color: '#666', marginTop: '5px' }
            }, 'Campo obrigatório para validação de segurança')
        );
    }

    function renderLoading() {
        return React.createElement('div', {
            style: { padding: '15px', background: '#f8f9fa', borderRadius: '5px', marginBottom: '15px' }
        },
            React.createElement('p', { style: { color: '#666' } }, 'Carregando informações de pagamento...')
        );
    }

    function renderContent(data) {
        return React.createElement('div', null,
            React.createElement('div', {
                dangerouslySetInnerHTML: { __html: getSimulateHtml(data) }
            }),
            React.createElement(CPFField)
        );
    }

    // CPF validation function
    function isValidCPF(cpf) {
        cpf = cpf.replace(/[^\d]+/g,'');
        if (cpf.length !== 11 || !!cpf.match(/(\d)\1{10}/)) return false;
        var sum = 0, remainder;
        for (var i = 1; i <= 9; i++) sum = sum + parseInt(cpf.substring(i-1, i)) * (11 - i);
        remainder = (sum * 10) % 11;
        if ((remainder === 10) || (remainder === 11)) remainder = 0;
        if (remainder !== parseInt(cpf.substring(9, 10)) ) return false;
        sum = 0;
        for (var i = 1; i <= 10; i++) sum = sum + parseInt(cpf.substring(i-1, i)) * (12 - i);
        remainder = (sum * 10) % 11;
        if ((remainder === 10) || (remainder === 11)) remainder = 0;
        if (remainder !== parseInt(cpf.substring(10, 11) ) ) return false;
        return true;
    }

    // Add event listener for checkout processing
    function setupCheckoutListener() {
        console.log('[PARCELOW JS] Setting up checkout listener for Blocks');
        
        if (window.wp && window.wp.data) {
            // Subscribe to checkout store changes
            var unsubscribe = window.wp.data.subscribe(function() {
                try {
                    var checkoutData = window.wp.data.select('wc/store/checkout');
                    if (!checkoutData) return;
                    
                    var isComplete = checkoutData.isComplete ? checkoutData.isComplete() : false;
                    var hasError = checkoutData.hasError ? checkoutData.hasError() : false;
                    
                    console.log('[PARCELOW JS] Checkout state:', { isComplete: isComplete, hasError: hasError });
                    
                    if (hasError) {
                        console.log('[PARCELOW JS] Checkout has error!');
                    }
                    
                    if (isComplete) {
                        console.log('[PARCELOW JS] Checkout is complete, checking redirect...');
                        var redirectUrl = checkoutData.getRedirectUrl ? checkoutData.getRedirectUrl() : '';
                        console.log('[PARCELOW JS] Redirect URL:', redirectUrl);
                        
                        if (redirectUrl && redirectUrl.indexOf('show_parcelow') !== -1) {
                            console.log('[PARCELOW JS] Redirecting to modal...');
                        }
                        unsubscribe();
                    }
                } catch(e) {
                    console.log('[PARCELOW JS] Checkout listener error:', e.message);
                }
            });
        }
    }
    
    // Try to setup the listener
    setTimeout(function() {
        try {
            setupCheckoutListener();
        } catch(e) {
            console.log('[PARCELOW JS] Could not setup checkout listener:', e.message);
        }
    }, 3000);

    // CNPJ validation function
    function isValidCNPJ(cnpj) {
        cnpj = cnpj.replace(/[^\d]+/g,'');
        if (cnpj.length !== 14) return false;
        if (/^(\d)\1+$/.test(cnpj)) return false;
        var size = cnpj.length - 2;
        var numbers = cnpj.substring(0,size);
        var digits = cnpj.substring(size);
        var sum = 0;
        var pos = size - 7;
        for (var i = size; i >= 1; i--) {
            sum += numbers.charAt(size - i) * pos--;
            if (pos < 2) pos = 9;
        }
        var result = sum % 11 < 2 ? 0 : 11 - sum % 11;
        if (result !== parseInt(digits.charAt(0))) return false;
        size = size + 1;
        numbers = cnpj.substring(0,size);
        sum = 0;
        pos = size - 7;
        for (var i = size; i >= 1; i--) {
            sum += numbers.charAt(size - i) * pos--;
            if (pos < 2) pos = 9;
        }
        result = sum % 11 < 2 ? 0 : 11 - sum % 11;
        if (result !== parseInt(digits.charAt(1))) return false;
        return true;
    }

    function ParcelowContent() {
        var state = useState ? useState(null) : [null, function(){}];
        var simulateData = state[0];
        var setSimulateData = state[1];

        useEffect(function() {
            var cached = document.getElementById('parcelow-sim-data');
            if (cached && cached.textContent) {
                try { setSimulateData(JSON.parse(cached.textContent)); return; } catch(e) {}
            }

            if (window.parcelowBlocksConfig && window.parcelowBlocksConfig.ajaxUrl) {
                var fd = new FormData();
                fd.append('action', 'parcelow_get_simulate_data');
                fd.append('nonce', window.parcelowBlocksConfig.nonce || '');

                fetch(window.parcelowBlocksConfig.ajaxUrl, { method: 'POST', body: fd })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    console.log('[PARCELOW] AJAX response:', data);
                    if (data.success && data.data) {
                        var el = document.getElementById('parcelow-sim-data') || document.createElement('div');
                        el.id = 'parcelow-sim-data'; el.style.display = 'none';
                        el.textContent = JSON.stringify(data.data);
                        document.body.appendChild(el);
                        setSimulateData(data.data);
                    }
                })
                .catch(function(err) {
                    console.log('[PARCELOW] Simulate error:', err);
                });
            }
        }, []);

        if (!simulateData) return renderLoading();
        return renderContent(simulateData);
    }

    // Register the payment method with WooCommerce Blocks
    e.registerPaymentMethod({
        name: n.id,
        label: React.createElement('div', { style: { fontWeight: 'bold' } }, n.title),
        content: React.createElement(ParcelowContent),
        edit: React.createElement('div', null, 'Parcelow - Configurações'),
        ariaLabel: n.title,
        canMakePayment: function() { return true; },
        supports: { features: n.supports || ['products'], checkoutFieldSets: ['billing'] },
        getData: function() {
            return {
                cpf: window.parcelowCheckoutCPF || localStorage.getItem('parcelow_cpf') || ''
            };
        },
        validate: function() {
            var cpf = window.parcelowCheckoutCPF || localStorage.getItem('parcelow_cpf') || '';
            var digits = cpf.replace(/\D/g, '');
            if (!cpf || digits.length < 11) {
                return {
                    errorMessage: 'CPF ou CNPJ é obrigatório para Parcelow.'
                };
            }
            if (digits.length === 11 && !isValidCPF(digits)) {
                return {
                    errorMessage: 'CPF inválido.'
                };
            }
            if (digits.length === 14 && !isValidCNPJ(digits)) {
                return {
                    errorMessage: 'CNPJ inválido.'
                };
            }
            return true;
        },
        // Use onPaymentSetup to send CPF via paymentMethodData to backend
        onPaymentSetup: function(dispatch, emitResponse) {
            var cpf = window.parcelowCheckoutCPF || localStorage.getItem('parcelow_cpf') || '';
            if (!cpf) return {};
            
            return {
                type: emitResponse.responseTypes.SUCCESS,
                meta: {
                    paymentMethodData: {
                        parcelow_cpf: cpf
                    }
                }
            };
        }
    });

    console.log('[PARCELOW JS] Payment method registered successfully');

    // Listen for checkout completion and redirect to Parcelow modal
    // This replicates the classic checkout ?show_parcelow flow
    function setupParcelowCheckoutRedirect() {
        // Only run on checkout page
        if (!window.location.href.match(/checkout/i)) {
            console.log('[PARCELOW JS] Not on checkout page, skipping redirect setup');
            return;
        }

        var redirectSetup = false;

        // Listen for WooCommerce Blocks checkout success via event listener
        if (window.wp && window.wp.data) {
            var unsubscribe = window.wp.data.subscribe(function() {
                try {
                    // Use correct WC Blocks store selectors
                    var checkoutData = window.wp.data.select('wc/store/checkout');
                    if (!checkoutData) return;

                    // Check if checkout is complete - WC Blocks 8.x+
                    var isComplete = false;
                    if (checkoutData.isComplete) {
                        isComplete = checkoutData.isComplete();
                    }

                    // Also check for processed order
                    if (!isComplete && checkoutData.hasProcessedOrder) {
                        isComplete = checkoutData.hasProcessedOrder();
                    }

                    console.log('[PARCELOW] Checkout state check - isComplete:', isComplete);

                    if (!isComplete) return;

                    // Only redirect once
                    if (redirectSetup) return;
                    redirectSetup = true;

                    console.log('[PARCELOW JS] Checkout is complete, redirecting to Parcelow modal');

                    var currentUrl = window.location.href;
                    if (currentUrl.indexOf('show_parcelow') === -1) {
                        var separator = currentUrl.indexOf('?') !== -1 ? '&' : '?';
                        var redirectUrl = currentUrl + separator + 'show_parcelow';
                        console.log('[PARCELOW JS] Redirecting to:', redirectUrl);
                        window.location.href = redirectUrl;
                    }
                    unsubscribe();
                } catch(e) {
                    console.log('[PARCELOW] Checkout check error:', e.message);
                }
            });
        }
    }

    // Try to setup the redirect after a short delay to ensure blocks are loaded
    setTimeout(function() {
        try {
            setupParcelowCheckoutRedirect();
        } catch(e) {
            console.log('[PARCELOW] Could not setup checkout redirect:', e.message);
        }
    }, 2000);

    // Handle modal display when ?show_parcelow is in URL (replicating classic checkout flow)
    (function() {
        var uri_parc = window.location.href;
        var exist_parc = false;
        if (uri_parc.indexOf("show_parcelow") !== -1) {
            exist_parc = true;
        }

        if (exist_parc) {
            jQuery(document).ready(function($) {
                $("body").append('<div id="boxHTMLModalParcelow"></div>');

                jQuery.ajax({
                    url: window.parcelowBlocksConfig.ajaxUrl,
                    type: "POST",
                    dataType: "JSON",
                    data: {
                        action: "wcppa_carrega_ajax",
                        acao: "INICIAFRONTPARCELOW",
                        uripag: window.location.href,
                    },
                    success: function (data) {
                        if (data.status == 1) {
                            $("#boxHTMLModalParcelow").html(data.texto);
                            setTimeout(() => {
                                var ped_cod_parcelow = $("#PARCELOW_COD_PED").val();
                                var acc = $("#PARCELOW_ACC").val();
                                var apihost = $("#PARCELOW_API_HOST").val();
                                var cpf_cnpj = window.parcelowCheckoutCPF || localStorage.getItem('parcelow_cpf') || $("#WC_PARCELOW_CNPJ_CPF").val();
                                $("#WC_PARCELOW_CNPJ_CPF").val(cpf_cnpj);

                                var myModal = new bootstrap.Modal(
                                    document.getElementById("mod_gatway_parcelow"),
                                    {
                                        keyboard: false,
                                    }
                                );
                                myModal.show();
                                if(cpf_cnpj.length > 14){
                                    wcppa_iniJS();
                                    wcppa_getParcelas("card_parcelas", ped_cod_parcelow, acc, apihost);
                                    $("#boxMeioPagto").css("display", "block");
                                }
                                else{
                                    wcppa_getQuestions(
                                        "#boxQuestions",
                                        ped_cod_parcelow,
                                        acc,
                                        apihost
                                    );
                                }
                            }, 1000);
                        }
                    },
                    error: function (request, status, error) {
                        console.log(request.responseText);
                    },
                });
            });
        }
    })();
})();