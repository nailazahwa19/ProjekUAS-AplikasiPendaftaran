import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';

@Injectable({
  providedIn: 'root'
})
export class ApiService {

  url = 'http://localhost/ra-api/';

  constructor(private http: HttpClient) { }

  daftarSiswa(data: any) {
    return this.http.post(
      this.url + 'daftar.php',
      data
    );
  }

  getData(){
    return this.http.get(
      this.url + 'tampil.php'
    );
  }

}