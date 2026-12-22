async function sendProperty(data) {
    try {
        const response = await fetch('../action/save/property.php', { method: 'POST', body: data });
        return await response.json();
    } catch (error) {
        return { status: 'error', message: 'The server did not answer. Please check your connection and try again.' };
    }
}

async function confirmDelete(what) {
    const answer = await Swal.fire({
        icon: 'warning', title: 'Delete ' + what + '?', text: 'This cannot be undone.',
        showCancelButton: true, confirmButtonText: 'Delete', confirmButtonColor: '#d33'
    });
    return answer.isConfirmed;
}
