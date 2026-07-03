import Swal from 'sweetalert2'

export function useConfirm() {
  async function confirmDelete(title = 'Are you sure?', text = 'This action cannot be undone.') {
    const result = await Swal.fire({
      title,
      text,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#4f46e5',
      cancelButtonColor: '#6b7280',
      confirmButtonText: 'Yes, delete',
      cancelButtonText: 'Cancel',
    })

    return result.isConfirmed
  }

  return { confirmDelete }
}

export function useNotification() {
  function success(message, title = 'Success') {
    return Swal.fire({ icon: 'success', title, text: message, timer: 2000, showConfirmButton: false })
  }

  function error(message, title = 'Error') {
    return Swal.fire({ icon: 'error', title, text: message })
  }

  return { success, error }
}
