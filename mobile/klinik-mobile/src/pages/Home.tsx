import {
  IonPage,
  IonContent,
  IonInput,
  IonButton,
} from '@ionic/react';

import './Home.css';
import { useState } from 'react';
import { useNavigate } from 'react-router-dom';

const API_URL = 'http://192.168.1.44:8000/api';

const Home: React.FC = () => {
  const [rm, setRM] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);

  const navigate = useNavigate();

  const handleLogin = async () => {
    if (!rm.trim() || !password.trim()) {
      setError('Nomor RM dan Password wajib diisi.');
      return;
    }

    setError('');
    setLoading(true);

    try {
      const response = await fetch(`${API_URL}/pasien/login`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
        },
        body: JSON.stringify({
          no_rm: rm.trim(),
          password: password,
        }),
      });

      const data = await response.json();

      if (!response.ok) {
        setError(data.message || 'Login gagal.');
        return;
      }

      localStorage.setItem('pasien_token', data.token);
      localStorage.setItem(
        'pasien_data',
        JSON.stringify(data.pasien)
      );

      navigate('/pasien', {
        state: {
          pasien: data.pasien,
        },
      });
    } catch {
      setError(
        'Tidak dapat terhubung ke server. Periksa koneksi jaringan.'

      );
    } finally {
      setLoading(false);
    }
  };

  return (
    <IonPage>
      <IonContent fullscreen>
        <div className="login-web-layout">

          <section className="login-welcome-panel">
            <div className="welcome-content">
              <div className="welcome-logo">+</div>

              <h1>Selamat Datang!</h1>

              <p>
                Klinik Pratama Sehat
                <br />
                Aplikasi untuk mengelola
                <br />
                layanan, pasien, dan obat.
              </p>
            </div>
          </section>

          <section className="login-form-panel">
            <div className="login-form-box">

              <h1>Masuk</h1>

              <div className="login-field">
                <IonInput
                  label="Nomor Rekam Medis"
                  labelPlacement="stacked"
                  placeholder="Masukkan nomor RM"
                  fill="outline"
                  value={rm}
                  onIonInput={(e) => {
                    setRM(e.detail.value ?? '');
                    setError('');
                  }}
                />
              </div>

              <div className="login-field">
                <IonInput
                  label="Password"
                  labelPlacement="stacked"
                  type="password"
                  placeholder="Password"
                  fill="outline"
                  value={password}
                  onIonInput={(e) => {
                    setPassword(e.detail.value ?? '');
                    setError('');
                  }}
                />
              </div>

              <p className="login-help">
                Lupa password? Hubungi Admin klinik.
              </p>

              {error && (
                <p className="login-error">
                  {error}
                </p>
              )}

              <IonButton
                className="login-submit"
                expand="block"
                onClick={handleLogin}
                disabled={loading}
              >
                {loading ? 'MEMERIKSA...' : 'MASUK'}
              </IonButton>

            </div>
          </section>

        </div>
      </IonContent>
    </IonPage>
  );
};

export default Home;