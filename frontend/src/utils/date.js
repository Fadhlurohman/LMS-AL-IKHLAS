/**
 * Format string tanggal (ISO atau format standar) menjadi format lokal Indonesia.
 * Contoh output: "4 Des 2026" atau "4 Desember 2026"
 */
export function formatDate(dateString, options = {}) {
  if (!dateString) return '-'
  
  try {
    const date = new Date(dateString)
    if (isNaN(date.getTime())) return dateString

    const defaultOptions = {
      day: 'numeric',
      month: 'short',
      year: 'numeric',
      ...options,
    }

    return new Intl.DateTimeFormat('id-ID', defaultOptions).format(date)
  } catch (e) {
    return dateString
  }
}

/**
 * Format tanggal dan jam. Contoh output: "4 Des 2026, 14:30"
 */
export function formatDateTime(dateString) {
  if (!dateString) return '-'
  return formatDate(dateString, {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}
