/**
 * @param {string} url
 * @param {Record<string, string | number>} params
 * @returns {Promise<{ data: unknown[], meta: { current_page: number, last_page: number, per_page: number, total: number } }>}
 */
export async function fetchPaginatedPatientList(url, params = {}) {
    const searchParams = new URLSearchParams();

    Object.entries(params).forEach(([key, value]) => {
        if (value === null || value === undefined || value === '') {
            return;
        }

        searchParams.set(key, String(value));
    });

    const query = searchParams.toString();
    const requestUrl = query === '' ? url : `${url}?${query}`;

    const response = await fetch(requestUrl, {
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
    });

    if (!response.ok) {
        throw new Error('Gagal memuat daftar pasien.');
    }

    return response.json();
}
