import axios from 'axios';
window.axios = axios;

import Swal from 'sweetalert2';

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

window.Swal = Swal;