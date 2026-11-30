import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  stages: [
    { duration: '15s', target: 10 },
    { duration: '15s', target: 30 },
    { duration: '15s', target: 50 },
  ],
  thresholds: {
    http_req_failed: ['rate<0.05'],
  },
};

export default function () {
  const res = http.get('http://127.0.0.1:8000/login');
  check(res, {
    'status 200 sin error 5xx': (r) => r.status === 200,
  });
  sleep(0.5);
}