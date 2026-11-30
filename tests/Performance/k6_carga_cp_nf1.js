import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  vus: 20,
  duration: '30s',
  thresholds: {
    http_req_duration: ['p(95)<500'],
    http_req_failed: ['rate<0.01'],
  },
};

export default function () {
  const resLogin = http.get('http://127.0.0.1:8000/login');
  check(resLogin, { 'GET /login status 200': (r) => r.status === 200 });

  const resPos = http.get('http://127.0.0.1:8000/pos', { redirects: 0 });
  check(resPos, { 'GET /pos protege sesion (302)': (r) => r.status === 302 });

  sleep(1);
}