const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

export async function postJson(url, body = {}) {
    const response = await fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-CSRF-TOKEN': csrf ?? '',
        },
        body: JSON.stringify(body),
    });

    const contentType = response.headers.get('content-type') ?? '';
    const payload = contentType.includes('application/json') ? await response.json() : { message: await response.text() };

    if (!response.ok) {
        throw new Error(payload.message || `HTTP ${response.status}`);
    }

    return payload;
}
