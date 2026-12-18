
<div class="company-chatbot" id="company-chatbot">
    <button
        style="background: {{ $data['mainDirectoryDetails']->company_color??'#263f70' }} !important;"
        class="company-chatbot-toggle"
        type="button"
        aria-expanded="false"
        aria-controls="company-chatbot-panel"
        >
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M4 5.75A2.75 2.75 0 0 1 6.75 3h10.5A2.75 2.75 0 0 1 20 5.75v7.5A2.75 2.75 0 0 1 17.25 16H10l-4.8 4.1a.75.75 0 0 1-1.2-.57V16.5A2.75 2.75 0 0 1 2 13.75v-8Zm2.75-1.25c-.69 0-1.25.56-1.25 1.25v8c0 .69.56 1.25 1.25 1.25h.75v2.92l3.75-3.2h6c.69 0 1.25-.56 1.25-1.25v-7.5c0-.69-.56-1.25-1.25-1.25H6.75Z"/>
        </svg>
        <span>Ask us</span>
    </button>

    <section
        class="company-chatbot-panel"
        id="company-chatbot-panel"
        role="dialog"
        aria-labelledby="company-chatbot-title"
        hidden
    >
        <header class="company-chatbot-header">
            <div class="company-chatbot-brand">
                <span class="company-chatbot-avatar" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 2a2 2 0 0 1 2 2v.35a7 7 0 0 1 5 6.65v4a3 3 0 0 1-3 3h-.25a4 4 0 0 1-7.5 0H8a3 3 0 0 1-3-3v-4a7 7 0 0 1 5-6.65V4a2 2 0 0 1 2-2Zm0 2.5a5.5 5.5 0 0 0-5.5 5.5v5a1.5 1.5 0 0 0 1.5 1.5h8a1.5 1.5 0 0 0 1.5-1.5v-5A5.5 5.5 0 0 0 12 4.5ZM9 10a1 1 0 1 1 0 2 1 1 0 0 1 0-2Zm6 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2Zm-5.5 5h5a2.5 2.5 0 0 1-5 0Z"/>
                    </svg>
                </span>
                <span class="company-chatbot-heading">
                    <strong id="company-chatbot-title">Company assistant</strong>
                    <span><i aria-hidden="true"></i> AI support</span>
                </span>
            </div>
            <button type="button" class="company-chatbot-close" aria-label="Close chat">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="m6.7 5.3 5.3 5.29 5.3-5.3a1 1 0 0 1 1.41 1.42l-5.29 5.3 5.3 5.29a1 1 0 0 1-1.42 1.41L12 13.42l-5.3 5.3a1 1 0 0 1-1.41-1.42l5.29-5.3-5.3-5.29A1 1 0 1 1 6.7 5.3Z"/>
                </svg>
            </button>
        </header>
        <div class="company-chatbot-messages notranslate" role="log" aria-live="polite">
            <p class="company-chatbot-message company-chatbot-assistant notranslate">
                Hi! I can help with questions about this company. What would you like to know?
            </p>
        </div>
        <form class="company-chatbot-form" method="POST" action="{{ route('company.chatbot.ask', $companyId) }}">
            @csrf
            <label class="visually-hidden" for="company-chatbot-question">Your question</label>
            <textarea
                id="company-chatbot-question"
                name="message"
                rows="2"
                maxlength="1000"
                placeholder="Ask a question..."
                aria-label="Ask a question"
                required
            ></textarea>
            <button type="submit" aria-label="Send message">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M3.4 20.2 21 12 3.4 3.8l.1 6.4 12.1 1.8-12.1 1.8-.1 6.4Z"/>
                </svg>
            </button>
        </form>
        <p class="company-chatbot-disclaimer">AI answers are based on this company's product catalog and uploaded documents.</p>
    </section>
</div>

<script>
    (function () {
        var chatbot = document.getElementById('company-chatbot');
        if (!chatbot) {
            return;
        }

        var toggle = chatbot.querySelector('.company-chatbot-toggle');
        var panel = chatbot.querySelector('.company-chatbot-panel');
        var close = chatbot.querySelector('.company-chatbot-close');
        var form = chatbot.querySelector('.company-chatbot-form');
        var input = chatbot.querySelector('textarea');
        var submit = form.querySelector('button[type="submit"]');
        var messages = chatbot.querySelector('.company-chatbot-messages');
        var token = form.querySelector('input[name="_token"]').value;

        function addMessage(text, role, sources) {
            var message = document.createElement('p');
            message.className = 'company-chatbot-message company-chatbot-' + role + ' notranslate';
            message.textContent = text;
            messages.appendChild(message);

            if (sources && sources.length) {
                var sourceMessage = document.createElement('p');
                sourceMessage.className = 'company-chatbot-sources notranslate';
                sourceMessage.textContent = 'Sources: ' + @json($data['mainDirectoryDetails']->title ?? 'This company');
                messages.appendChild(sourceMessage);
            }

            messages.scrollTop = messages.scrollHeight;
        }

        function addProductCards(products) {
            if (!Array.isArray(products) || products.length === 0) {
                return;
            }

            var cards = document.createElement('div');
            cards.className = 'company-chatbot-products';
            cards.setAttribute('aria-label', 'Matching products');

            products.forEach(function (product) {
                if (!product || !product.name || !product.image_url) {
                    return;
                }

                var imageUrl;
                try {
                    imageUrl = new URL(product.image_url, window.location.href);
                } catch (error) {
                    return;
                }
                if (imageUrl.protocol !== 'http:' && imageUrl.protocol !== 'https:') {
                    return;
                }

                var card = document.createElement(product.url ? 'a' : 'div');
                card.className = 'company-chatbot-product';
                if (product.url) {
                    var productUrl;
                    try {
                        productUrl = new URL(product.url, window.location.href);
                    } catch (error) {
                        return;
                    }
                    if (productUrl.origin !== window.location.origin) {
                        return;
                    }
                    card.href = productUrl.href;
                    card.target = '_blank';
                    card.rel = 'noopener noreferrer';
                }

                var image = document.createElement('img');
                image.src = imageUrl.href;
                image.alt = product.name;
                image.loading = 'lazy';
                card.appendChild(image);

                var name = document.createElement('span');
                name.className = 'company-chatbot-product-name';
                name.textContent = product.name;
                card.appendChild(name);

                if (product.price) {
                    var price = document.createElement('span');
                    price.className = 'company-chatbot-product-price';
                    price.textContent = product.price;
                    card.appendChild(price);
                }

                cards.appendChild(card);
            });

            if (cards.childElementCount > 0) {
                messages.appendChild(cards);
                messages.scrollTop = messages.scrollHeight;
            }
        }

        function setOpen(isOpen) {
            panel.hidden = !isOpen;
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            if (isOpen) {
                input.focus();
            }
        }

        toggle.addEventListener('click', function () {
            setOpen(panel.hidden);
        });
        close.addEventListener('click', function () {
            setOpen(false);
            toggle.focus();
        });

        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            var question = input.value.trim();
            if (!question || submit.disabled) {
                return;
            }

            addMessage(question, 'user');
            input.value = '';
            submit.disabled = true;
            var typing = document.createElement('p');
            typing.className = 'company-chatbot-message company-chatbot-assistant company-chatbot-typing notranslate';
            typing.textContent = 'Please wait...';
            messages.appendChild(typing);
            messages.scrollTop = messages.scrollHeight;

            try {
                var response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: JSON.stringify({ message: question })
                });

                if (response.status === 419) {
                    throw new Error('Your session has expired. Please refresh the page and try again.');
                }

                var result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Unable to send your question.');
                }

                typing.remove();
                addMessage(result.answer, 'assistant', result.sources);
                addProductCards(result.products);
            } catch (error) {
                typing.remove();
                addMessage(error.message || 'Unable to send your question. Please try again.', 'assistant');
            } finally {
                submit.disabled = false;
                input.focus();
            }
        });
    })();
</script>
