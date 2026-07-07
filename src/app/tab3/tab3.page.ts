import { Component, OnInit } from '@angular/core';
import { ApiService } from '../../services/api.service';

@Component({
  selector: 'app-tab3',
  templateUrl: './tab3.page.html',
  styleUrls: ['./tab3.page.scss'],
  standalone: false,
})

export class Tab3Page implements OnInit {

  data:any=[];

  constructor(
    private api: ApiService
  ) {}

  ngOnInit() {
    this.tampil();
  }

  tampil(){

    this.api.getData()
    .subscribe((res:any)=>{

      this.data = res;

    });

  }

}