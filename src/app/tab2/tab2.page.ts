import { Component } from '@angular/core';
import { Router } from '@angular/router';
import { ApiService } from '../../services/api.service';

@Component({
  selector: 'app-tab2',
  templateUrl: './tab2.page.html',
  styleUrls: ['./tab2.page.scss'],
  standalone: false,
})

export class Tab2Page {

  form:any = {
    nama_siswa:'',
    tempat_lahir:'',
    tanggal_lahir:'',
    jenis_kelamin:'',
    kewarganegaraan:'',
    nik:'',
    anak_ke:'',
    jumlah_saudara:'',
    agama:'',
    cita_cita:'',
    hobi:'',
    imunisasi:'',
    no_kk:''
  };

  constructor(
    private api: ApiService,
    private router: Router
  ) {}

  simpan(){

    this.api.daftarSiswa(this.form)
    .subscribe((res:any)=>{

      alert('Data berhasil disimpan');

      this.router.navigate([
        '/tabs/tab3'
      ]);

    }, error => {

      alert('Data gagal disimpan');
      console.log(error);

    });

  }

}